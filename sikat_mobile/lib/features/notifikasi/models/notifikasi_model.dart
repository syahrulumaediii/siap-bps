class NotifikasiModel {
  final String id;
  final String judul;
  final String pesan;
  final String? url;
  final bool isRead;
  final String? waktuRelatif;

  const NotifikasiModel({
    required this.id,
    required this.judul,
    required this.pesan,
    this.url,
    required this.isRead,
    this.waktuRelatif,
  });

  factory NotifikasiModel.fromJson(Map<String, dynamic> json) {
    return NotifikasiModel(
      id: json['id']?.toString() ?? '',
      judul: (json['judul'] ?? json['tipe'])?.toString() ?? 'Notifikasi SiKAT',
      pesan: json['pesan']?.toString() ?? '',
      url: json['url']?.toString(),
      isRead: json['is_read'] == true,
      waktuRelatif: (json['waktu_relatif'] ?? json['created_at_human'])?.toString(),
    );
  }
}
