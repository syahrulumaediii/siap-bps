import 'package:flutter/foundation.dart';
import '../../../core/network/api_exception.dart';
import '../models/user_model.dart';
import '../repositories/auth_repository.dart';

class AuthProvider extends ChangeNotifier {
  final AuthRepository authRepository;

  UserModel? _user;
  bool _isLoading = false;
  String? _errorMessage;
  Map<String, List<String>>? _validationErrors;

  AuthProvider({required this.authRepository});

  UserModel? get user => _user;
  bool get isAuthenticated => _user != null;
  bool get isLoading => _isLoading;
  String? get errorMessage => _errorMessage;
  Map<String, List<String>>? get validationErrors => _validationErrors;

  void clearError() {
    _errorMessage = null;
    _validationErrors = null;
    notifyListeners();
  }

  Future<bool> checkSession() async {
    final hasToken = await authRepository.tokenStorage.hasToken();
    if (!hasToken) {
      _user = null;
      notifyListeners();
      return false;
    }

    _isLoading = true;
    notifyListeners();

    try {
      _user = await authRepository.fetchMe();
      _errorMessage = null;
      return true;
    } catch (_) {
      await authRepository.tokenStorage.deleteToken();
      _user = null;
      return false;
    } finally {
      _isLoading = false;
      notifyListeners();
    }
  }

  Future<bool> login({required String nip, required String password}) async {
    _isLoading = true;
    _errorMessage = null;
    _validationErrors = null;
    notifyListeners();

    try {
      final result = await authRepository.login(nip: nip, password: password);
      _user = result.user;
      return true;
    } on ApiException catch (e) {
      _errorMessage = e.firstValidationMessage;
      _validationErrors = e.errors;
      return false;
    } catch (_) {
      _errorMessage = 'Terjadi kesalahan saat mencoba masuk.';
      return false;
    } finally {
      _isLoading = false;
      notifyListeners();
    }
  }

  Future<void> logout() async {
    _isLoading = true;
    notifyListeners();
    try {
      await authRepository.logout();
    } catch (_) {
      // Ignore network error during logout; token is already cleared in finally
    } finally {
      _user = null;
      _isLoading = false;
      notifyListeners();
    }
  }

  void handleUnauthorized() {
    _user = null;
    _errorMessage = 'Sesi Anda telah berakhir. Silakan login kembali.';
    notifyListeners();
  }

  Future<void> updatePreferensi({
    required bool notifEmailAktif,
    required bool notifWhatsappAktif,
    String? nomorWhatsapp,
  }) async {
    _user = await authRepository.updatePreferensiNotifikasi(
      notifEmailAktif: notifEmailAktif,
      notifWhatsappAktif: notifWhatsappAktif,
      nomorWhatsapp: nomorWhatsapp,
    );
    notifyListeners();
  }
}
