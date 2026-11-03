class SuratModel {
  final int id;
  final String jenis;
  final String nomorSurat;
  final String? tanggalSurat;
  final String? pengirim;
  final String? penerima;
  final String perihal;
  final String? ringkasan;
  final String sifat;
  final String status;

  const SuratModel({
    required this.id,
    required this.jenis,
    required this.nomorSurat,
    this.tanggalSurat,
    this.pengirim,
    this.penerima,
    required this.perihal,
    this.ringkasan,
    required this.sifat,
    required this.status,
  });

  factory SuratModel.fromJson(Map<String, dynamic> json) {
    return SuratModel(
      id: (json['id'] as num?)?.toInt() ?? 0,
      jenis: json['jenis']?.toString() ?? 'masuk',
      nomorSurat: json['nomor_surat']?.toString() ?? '-',
      tanggalSurat: json['tanggal_surat']?.toString(),
      pengirim: json['pengirim']?.toString(),
      penerima: json['penerima']?.toString(),
      perihal: json['perihal']?.toString() ?? '',
      ringkasan: json['ringkasan']?.toString(),
      sifat: json['sifat']?.toString() ?? 'biasa',
      status: json['status']?.toString() ?? 'diterima',
    );
  }
}
