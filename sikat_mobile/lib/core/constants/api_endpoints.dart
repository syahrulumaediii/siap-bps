class ApiEndpoints {
  static const String login = '/login';
  static const String logout = '/logout';
  static const String me = '/me';
  static const String profilePassword = '/profile/password';
  static const String updatePassword = '/profile/password';
  static const String profilePreferensi = '/profile/preferensi-notifikasi';
  static const String updatePreferensiNotifikasi = '/profile/preferensi-notifikasi';

  static const String dashboard = '/dashboard';
  static const String masterOptions = '/master/options';

  static const String agenda = '/agenda';
  static String agendaDetail(int id) => '/agenda/$id';
  static String agendaDokumentasi(int agendaId) => '/agenda/$agendaId/dokumentasi';
  static String agendaDokumentasiDelete(int agendaId, int dokId) =>
      '/agenda/$agendaId/dokumentasi/$dokId';
  static String dokumentasiUnduh(int dokId) => '/dokumentasi/$dokId/unduh';

  static const String cutiSaya = '/cuti-saya';
  static const String kalenderEvents = '/kalender/events';

  static const String sppd = '/sppd';
  static String sppdDetail(int id) => '/sppd/$id';
  static String sppdSubmit(int id) => '/sppd/$id/submit';

  static const String spj = '/spj';
  static String spjDetail(int id) => '/spj/$id';
  static String spjUploadDokumen(int spjId, int dokId) => '/spj/$spjId/dokumen/$dokId';
  static String spjDokumen(int spjId, int dokId) => '/spj/$spjId/dokumen/$dokId';

  static const String surat = '/surat';
  static const String disposisiSaya = '/disposisi-saya';
  static String disposisiStatus(int id) => '/disposisi/$id/status';

  static const String notifikasi = '/notifikasi';
  static String notifikasiDibaca(String id) => '/notifikasi/$id/dibaca';
  static const String notifikasiDibacaSemua = '/notifikasi/dibaca-semua';
}
