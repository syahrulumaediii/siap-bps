import '../../../core/constants/api_endpoints.dart';
import '../../../core/network/api_client.dart';
import '../../../core/storage/token_storage.dart';
import '../models/user_model.dart';

class LoginResponse {
  final String token;
  final UserModel user;

  const LoginResponse({
    required this.token,
    required this.user,
  });
}

class AuthRepository {
  final ApiClient apiClient;
  final TokenStorage tokenStorage;

  AuthRepository({
    required this.apiClient,
    required this.tokenStorage,
  });

  Future<LoginResponse> login({
    required String nip,
    required String password,
    String deviceName = 'SiKAT-Mobile',
  }) async {
    final json = await apiClient.post(
      ApiEndpoints.login,
      data: {
        'nip': nip.trim(),
        'password': password,
        'device_name': deviceName,
      },
    );

    final data = (json['data'] as Map<String, dynamic>?) ?? {};
    final token = data['token']?.toString() ?? '';
    final userJson = (data['user'] as Map<String, dynamic>?) ?? {};
    final user = UserModel.fromJson(userJson);

    if (token.isNotEmpty) {
      await tokenStorage.saveToken(token);
    }

    return LoginResponse(token: token, user: user);
  }

  Future<UserModel> fetchMe() async {
    final json = await apiClient.get(ApiEndpoints.me);
    final data = (json['data'] as Map<String, dynamic>?) ?? {};
    return UserModel.fromJson(data);
  }

  Future<void> logout() async {
    try {
      await apiClient.post(ApiEndpoints.logout);
    } finally {
      await tokenStorage.deleteToken();
    }
  }

  Future<void> updatePassword({
    required String currentPassword,
    required String newPassword,
    required String newPasswordConfirmation,
  }) async {
    await apiClient.put(
      ApiEndpoints.updatePassword,
      data: {
        'current_password': currentPassword,
        'password': newPassword,
        'password_confirmation': newPasswordConfirmation,
      },
    );
  }

  Future<UserModel> updatePreferensiNotifikasi({
    required bool notifEmailAktif,
    required bool notifWhatsappAktif,
    String? nomorWhatsapp,
  }) async {
    final json = await apiClient.put(
      ApiEndpoints.updatePreferensiNotifikasi,
      data: {
        'notif_email_aktif': notifEmailAktif,
        'notif_whatsapp_aktif': notifWhatsappAktif,
        'nomor_whatsapp': nomorWhatsapp,
      },
    );
    final data = (json['data'] as Map<String, dynamic>?) ?? {};
    return UserModel.fromJson(data);
  }
}
