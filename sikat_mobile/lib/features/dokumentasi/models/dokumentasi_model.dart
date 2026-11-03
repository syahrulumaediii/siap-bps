class DokumentasiModel {
  final int id;
  final int agendaId;
  final String namaFile;
  final String tipeFile;
  final int ukuran;
  final String? ukuranFormatted;
  final bool isImage;
  final String downloadUrl;

  const DokumentasiModel({
    required this.id,
    required this.agendaId,
    required this.namaFile,
    required this.tipeFile,
    required this.ukuran,
    this.ukuranFormatted,
    this.isImage = false,
    this.downloadUrl = '',
  });

  bool get isPdf => tipeFile.toLowerCase().contains('pdf') || namaFile.toLowerCase().endsWith('.pdf');

  factory DokumentasiModel.fromJson(Map<String, dynamic> json) {
    return DokumentasiModel(
      id: (json['id'] as num?)?.toInt() ?? 0,
      agendaId: (json['agenda_id'] as num?)?.toInt() ?? 0,
      namaFile: json['nama_file']?.toString() ?? 'berkas',
      tipeFile: json['tipe_file']?.toString() ?? 'application/octet-stream',
      ukuran: (json['ukuran'] as num?)?.toInt() ?? 0,
      ukuranFormatted: (json['ukuran_formatted'] ?? json['ukuran_label'])?.toString(),
      isImage: json['is_image'] == true,
      downloadUrl: json['download_url']?.toString() ?? '',
    );
  }
}
