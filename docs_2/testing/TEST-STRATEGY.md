# Test Strategy

**Status:** Draft kerangka; stack, risiko, dan modul belum ditetapkan.

## Tujuan
Menentukan lapisan pengujian, lingkungan, data, bukti, dan gerbang kualitas CMS LT.

## Lapisan pengujian
Pilih sesuai arsitektur: unit; integration; API/contract; database/migration; UI/component; end-to-end; security; accessibility; responsive/browser; performance/load; backup/restore. Strategi final berdasarkan risiko dan stack.

## Lingkungan dan data
Pisahkan development, test, staging, production. Tes destruktif hanya pada environment terisolasi. Gunakan fixture sintetis berlabel; jangan gunakan data pribadi/produksi tanpa dasar dan prosedur sah. Fixture tidak boleh terbit sebagai konten nyata.

## Quality gates
Lint/format; static analysis; automated tests; migration/schema validation; security checks; visual/responsive acceptance; review defect.

## Pelaporan
Sebut perintah, environment, versi runtime, hasil, jumlah tes bila tersedia, kegagalan, dan batas cakupan. Jangan menyatakan lulus jika hanya sebagian tes berjalan.
