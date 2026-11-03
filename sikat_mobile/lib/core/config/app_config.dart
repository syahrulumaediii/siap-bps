import 'package:flutter/foundation.dart';

class AppConfig {
  static const String appName = 'SiKAT';
  static const String appFullName = 'Sistem Informasi Kalender Aktivitas Terpadu';
  static const String appDescription =
      'SiKAT adalah sistem informasi terpadu untuk pengelolaan kalender aktivitas, perjalanan dinas, SPPD, pertanggungjawaban perjalanan dinas, tracking SPJ/SPG, surat-menyurat, disposisi, pelaporan, dan dokumentasi kegiatan.';

  static const String devBaseUrl = String.fromEnvironment(
    'SIKAT_DEV_API_URL',
    defaultValue: 'http://10.0.2.2:8000/api/v1',
  );

  static const String prodBaseUrl = String.fromEnvironment(
    'SIKAT_PROD_API_URL',
    defaultValue: 'https://sikat.bps-cirebon.go.id/api/v1',
  );

  static const bool pushNotificationEnabled = bool.fromEnvironment(
    'SIKAT_FCM_ENABLED',
    defaultValue: false,
  );

  static String get baseUrl => kReleaseMode ? prodBaseUrl : devBaseUrl;
}
