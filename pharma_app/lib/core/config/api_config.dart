import 'package:flutter/foundation.dart';

enum AppEnvironment { dev, staging, production }

class ApiConfig {
  static const String _basePath = '/api/v1';
  static const String _environmentKey = 'APP_ENV';
  static const String _baseUrlOverrideKey = 'LARAVEL_API_BASE_URL';
  static const String _devBaseUrlKey = 'LARAVEL_API_BASE_URL_DEV';
  static const String _stagingBaseUrlKey = 'LARAVEL_API_BASE_URL_STAGING';
  static const String _productionBaseUrlKey = 'LARAVEL_API_BASE_URL_PRODUCTION';

  static AppEnvironment get environment {
    const value = String.fromEnvironment(
      _environmentKey,
      defaultValue: 'dev',
    );

    switch (value.toLowerCase()) {
      case 'dev':
      case 'development':
        return AppEnvironment.dev;
      case 'production':
      case 'prod':
        return AppEnvironment.production;
      case 'staging':
      case 'stage':
        return AppEnvironment.staging;
      default:
        throw StateError(
          'Unsupported APP_ENV value: $value. '
          'Use dev, staging, or production.',
        );
    }
  }

  static String get baseUrl {
    const configured = String.fromEnvironment(_baseUrlOverrideKey);
    if (configured.isNotEmpty) {
      return _normalizeBaseUrl(configured);
    }

    switch (environment) {
      case AppEnvironment.dev:
        return _resolveDevBaseUrl();
      case AppEnvironment.staging:
        return _resolveRequiredBaseUrl(
          envKey: _stagingBaseUrlKey,
          environmentName: 'staging',
        );
      case AppEnvironment.production:
        return _resolveRequiredBaseUrl(
          envKey: _productionBaseUrlKey,
          environmentName: 'production',
        );
    }
  }

  static String _resolveDevBaseUrl() {
    const configuredDev = String.fromEnvironment(_devBaseUrlKey);
    if (configuredDev.isNotEmpty) {
      return _normalizeBaseUrl(configuredDev);
    }

    return _normalizeBaseUrl(_defaultDevBaseUrl);
  }

  static String _resolveRequiredBaseUrl({
    required String envKey,
    required String environmentName,
  }) {
    final configured = String.fromEnvironment(envKey);
    if (configured.isNotEmpty) {
      return _normalizeBaseUrl(configured);
    }

    throw StateError(
      'Missing API base URL for $environmentName. '
      'Pass --dart-define=$envKey=https://your-api-host$_basePath '
      'or use --dart-define=$_baseUrlOverrideKey=https://your-api-host$_basePath.',
    );
  }

  static String _normalizeBaseUrl(String value) {
    return value.trim().replaceFirst(RegExp(r'/*$'), '');
  }

  static String get _defaultDevBaseUrl {
    if (kIsWeb) {
      return 'http://127.0.0.1:8000$_basePath';
    }

    switch (defaultTargetPlatform) {
      case TargetPlatform.android:
        return 'http://127.0.0.1:8000$_basePath';
      default:
        return 'http://127.0.0.1:8000$_basePath';
    }
  }
}
