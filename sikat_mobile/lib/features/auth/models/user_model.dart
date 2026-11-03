class UserModel {
  final int id;
  final String nip;
  final String nama;
  final String? email;
  final String? nomorWhatsapp;
  final String? jabatan;
  final String role;
  final String? timNama;
  final bool notifEmailAktif;
  final bool notifWhatsappAktif;

  const UserModel({
    required this.id,
    required this.nip,
    required this.nama,
    this.email,
    this.nomorWhatsapp,
    this.jabatan,
    required this.role,
    this.timNama,
    this.notifEmailAktif = true,
    this.notifWhatsappAktif = true,
  });

  String get name => nama;

  factory UserModel.fromJson(Map<String, dynamic> json) {
    final timMap = json['tim'] as Map<String, dynamic>?;
    final prefMap = json['preferensi_notifikasi'] as Map<String, dynamic>?;

    return UserModel(
      id: (json['id'] as num?)?.toInt() ?? 0,
      nip: json['nip']?.toString() ?? '',
      nama: (json['nama'] ?? json['name'])?.toString() ?? '',
      email: json['email']?.toString(),
      nomorWhatsapp: (json['nomor_whatsapp'] ?? json['no_whatsapp'])?.toString(),
      jabatan: json['jabatan']?.toString(),
      role: json['role']?.toString() ?? 'pegawai',
      timNama: (json['tim_nama'] ?? timMap?['nama'])?.toString(),
      notifEmailAktif: json['notif_email_aktif'] as bool? ??
          (prefMap?['email_enabled'] != false),
      notifWhatsappAktif: json['notif_whatsapp_aktif'] as bool? ??
          (prefMap?['whatsapp_enabled'] != false),
    );
  }
}
