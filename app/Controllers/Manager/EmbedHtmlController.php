<?php

namespace App\Controllers\Manager;

use App\Controllers\BaseController;
use App\Libraries\AuditLogger;
use App\Libraries\EmbedHtmlFile;
use CodeIgniter\HTTP\ResponseInterface;
use RuntimeException;
use Throwable;

class EmbedHtmlController extends BaseController
{
    public function upload(int $id): ResponseInterface
    {
        $db = db_connect();
        $row = $db->table('objek o')->select('o.id,o.nama,o.data,jo.kode')
            ->join('jenis_objek jo', 'jo.id=o.jenis_objek_id')
            ->where('o.id', $id)->where('o.deleted_at', null)->get()->getRowArray();
        if (! $row || $row['kode'] !== 'embed_html') {
            return redirect()->back()->with('error', 'Objek Embed HTML tidak ditemukan.');
        }

        $file = $this->request->getFile('file_html');
        if (! $file || ! $file->isValid() || $file->hasMoved()
            || strtolower($file->getExtension()) !== 'html'
        ) {
            return redirect()->back()->with('error', 'Pilih satu file berekstensi .html yang valid.');
        }

        $htmlFile = new EmbedHtmlFile();
        $installedFile = null;

        try {
            $installedFile = $htmlFile->install($file->getTempName(), $id);
            $html = $installedFile;
            $data = json_decode((string) $row['data'], true) ?: [];
            $data['file_html'] = $html;

            $db->transBegin();
            $db->table('objek')->where('id', $id)->update([
                'data' => json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR),
                'diubah_oleh' => (int) (auth()->user()->id ?? 0),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
            (new AuditLogger($db))->record('unggah', 'objek', $id, 'Mengunggah file Embed HTML versi ' . $html['version']);
            if ($db->transStatus() === false) {
                throw new RuntimeException('Transaksi metadata dan Audit Log Embed HTML gagal.');
            }
            $db->transCommit();

            return redirect()->to(site_url('manager/objek/' . $id . '/edit'))
                ->with('message', 'File HTML berhasil diunggah dan diaktifkan.');
        } catch (Throwable $e) {
            $db->transRollback();
            if ($installedFile !== null) {
                $htmlFile->delete($id, $installedFile);
            }
            log_message('error', 'Embed HTML upload gagal untuk objek {id}: {message}', [
                'id' => $id,
                'message' => $e->getMessage(),
            ]);
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}
