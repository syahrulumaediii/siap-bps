import 'package:dio/dio.dart';
import 'package:flutter/foundation.dart';
import '../config/app_config.dart';
import '../storage/token_storage.dart';
import 'api_exception.dart';

class ApiClient {
  final Dio _dio;
  final TokenStorage tokenStorage;
  VoidCallback? onUnauthorized;

  ApiClient({
    required this.tokenStorage,
    Dio? dio,
    this.onUnauthorized,
  }) : _dio = dio ??
            Dio(
              BaseOptions(
                baseUrl: AppConfig.baseUrl,
                connectTimeout: const Duration(seconds: 20),
                receiveTimeout: const Duration(seconds: 20),
                headers: {
                  'Accept': 'application/json',
                  'Content-Type': 'application/json',
                },
              ),
            ) {
    _dio.interceptors.add(
      InterceptorsWrapper(
        onRequest: (options, handler) async {
          final token = await tokenStorage.getToken();
          if (token != null && token.isNotEmpty) {
            options.headers['Authorization'] = 'Bearer $token';
          }
          handler.next(options);
        },
        onError: (DioException error, handler) async {
          if (error.response?.statusCode == 401) {
            await tokenStorage.deleteToken();
            onUnauthorized?.call();
          }
          handler.next(error);
        },
      ),
    );
  }

  Dio get dio => _dio;

  Future<Map<String, dynamic>> get(
    String path, {
    Map<String, dynamic>? queryParameters,
  }) async {
    try {
      final response = await _dio.get(path, queryParameters: queryParameters);
      return _normalizeResponse(response.data);
    } on DioException catch (e) {
      throw _handleDioError(e);
    }
  }

  Future<Map<String, dynamic>> post(
    String path, {
    dynamic data,
  }) async {
    try {
      final response = await _dio.post(path, data: data);
      return _normalizeResponse(response.data);
    } on DioException catch (e) {
      throw _handleDioError(e);
    }
  }

  Future<Map<String, dynamic>> postMultipart(
    String path, {
    required FormData formData,
  }) async {
    try {
      final response = await _dio.post(
        path,
        data: formData,
        options: Options(contentType: 'multipart/form-data'),
      );
      return _normalizeResponse(response.data);
    } on DioException catch (e) {
      throw _handleDioError(e);
    }
  }

  Future<Map<String, dynamic>> put(
    String path, {
    dynamic data,
  }) async {
    try {
      final response = await _dio.put(path, data: data);
      return _normalizeResponse(response.data);
    } on DioException catch (e) {
      throw _handleDioError(e);
    }
  }

  Future<Map<String, dynamic>> patch(
    String path, {
    dynamic data,
  }) async {
    try {
      final response = await _dio.patch(path, data: data);
      return _normalizeResponse(response.data);
    } on DioException catch (e) {
      throw _handleDioError(e);
    }
  }

  Future<Map<String, dynamic>> delete(String path) async {
    try {
      final response = await _dio.delete(path);
      return _normalizeResponse(response.data);
    } on DioException catch (e) {
      throw _handleDioError(e);
    }
  }

  Map<String, dynamic> _normalizeResponse(dynamic data) {
    if (data is Map<String, dynamic>) {
      return data;
    }
    return {'data': data};
  }

  ApiException _handleDioError(DioException error) {
    final statusCode = error.response?.statusCode;
    final data = error.response?.data;

    if (data is Map<String, dynamic>) {
      final message = (data['message'] as String?) ??
          _defaultMessageForStatus(statusCode);
      final rawErrors = data['errors'];
      final Map<String, List<String>> validationErrors = {};

      if (rawErrors is Map) {
        rawErrors.forEach((key, value) {
          if (value is List) {
            validationErrors[key.toString()] =
                value.map((e) => e.toString()).toList();
          } else if (value != null) {
            validationErrors[key.toString()] = [value.toString()];
          }
        });
      }

      return ApiException(
        message: message,
        statusCode: statusCode,
        validationErrors: validationErrors,
      );
    }

    return ApiException(
      message: _defaultMessageForStatus(statusCode),
      statusCode: statusCode,
    );
  }

  String _defaultMessageForStatus(int? statusCode) {
    switch (statusCode) {
      case 401:
        return 'Sesi autentikasi tidak valid atau telah berakhir. Silakan login kembali.';
      case 403:
        return 'Anda tidak memiliki hak akses untuk melakukan tindakan ini.';
      case 404:
        return 'Data atau halaman yang diminta tidak ditemukan.';
      case 422:
        return 'Validasi data gagal.';
      case 429:
        return 'Terlalu banyak permintaan. Silakan coba beberapa saat lagi.';
      default:
        return 'Terjadi gangguan jaringan atau koneksi ke server SiKAT.';
    }
  }
}
