class ApiException implements Exception {
  final String message;
  final int? statusCode;
  final Map<String, List<String>> validationErrors;

  const ApiException({
    required this.message,
    this.statusCode,
    this.validationErrors = const {},
  });

  Map<String, List<String>> get errors => validationErrors;

  String get firstValidationMessage => detailedMessage;

  String? firstErrorFor(String field) {
    final errs = validationErrors[field];
    if (errs != null && errs.isNotEmpty) {
      return errs.first;
    }
    return null;
  }

  String get detailedMessage {
    if (validationErrors.isEmpty) {
      return message;
    }
    final allMessages = validationErrors.values.expand((e) => e).toList();
    if (allMessages.isEmpty) {
      return message;
    }
    return allMessages.join('\n');
  }

  @override
  String toString() => message;
}
