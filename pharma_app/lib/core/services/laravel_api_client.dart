import 'dart:convert';

import 'package:http/http.dart' as http;
import 'package:pharma/core/config/api_config.dart';
import 'package:pharma/core/session/app_session.dart';
import 'package:pharma/core/models/current_user.dart';
import 'package:pharma/core/models/district_option.dart';
import 'package:pharma/core/models/pharmacy_detail.dart';
import 'package:pharma/core/models/login_result.dart';
import 'package:pharma/core/models/pharmacy_summary.dart';
import 'package:pharma/core/models/violation_summary.dart';
import 'package:pharma/core/utils/json_utils.dart';

class ApiException implements Exception {
  final String message;

  const ApiException(this.message);

  @override
  String toString() => message;
}

class LaravelApiClient {
  LaravelApiClient({http.Client? httpClient})
    : _httpClient = httpClient ?? http.Client();

  final http.Client _httpClient;

  Uri _buildUri(String path, [Map<String, String>? queryParameters]) {
    final normalizedPath = path.startsWith('/') ? path.substring(1) : path;

    return Uri.parse(
      '${ApiConfig.baseUrl}/$normalizedPath',
    ).replace(queryParameters: queryParameters);
  }

  Future<LoginResult> login({
    required String email,
    required String password,
  }) async {
    final response = await _httpClient.post(
      _buildUri('auth/login'),
      headers: const {
        'Accept': 'application/json',
        'Content-Type': 'application/json',
      },
      body: jsonEncode({'email': email, 'password': password}),
    );

    final payload = _decode(response);

    if (response.statusCode != 200) {
      _throwApiException(
        response: response,
        payload: payload,
        fallback: 'Login failed.',
      );
    }

    return LoginResult(
      token: JsonUtils.asString(payload['token']),
      user: CurrentUser.fromJson(JsonUtils.asMap(payload['user'])),
    );
  }

  Future<CurrentUser> fetchCurrentUser(String token) async {
    final response = await _httpClient.get(
      _buildUri('me'),
      headers: _authorizedHeaders(token),
    );

    final payload = _decode(response);

    if (response.statusCode != 200) {
      _throwApiException(
        response: response,
        payload: payload,
        fallback: 'Failed to load current user.',
        clearSessionOnUnauthorized: true,
      );
    }

    return CurrentUser.fromJson(JsonUtils.asMap(payload['data']));
  }

  Future<List<DistrictOption>> fetchDistricts({
    required String token,
  }) async {
    final response = await _httpClient.get(
      _buildUri('meta/districts'),
      headers: _authorizedHeaders(token),
    );

    final payload = _decode(response);

    if (response.statusCode != 200) {
      _throwApiException(
        response: response,
        payload: payload,
        fallback: 'Failed to load districts.',
        clearSessionOnUnauthorized: true,
      );
    }

    final items = JsonUtils.asList(payload['data']);
    return items
        .map((item) => DistrictOption.fromJson(JsonUtils.asMap(item)))
        .toList();
  }

  Future<List<PharmacySummary>> fetchPharmacies({
    required String token,
    String? status,
    String? search,
  }) async {
    final queryParameters = <String, String>{'per_page': '100'};

    if (status != null && status.isNotEmpty && status != 'all') {
      queryParameters['status'] = status;
    }

    final normalizedSearch = search?.trim();
    if (normalizedSearch != null && normalizedSearch.isNotEmpty) {
      queryParameters['search'] = normalizedSearch;
    }

    final response = await _httpClient.get(
      _buildUri('pharmacies', queryParameters),
      headers: _authorizedHeaders(token),
    );

    final payload = _decode(response);

    if (response.statusCode != 200) {
      _throwApiException(
        response: response,
        payload: payload,
        fallback: 'Failed to load pharmacies.',
        clearSessionOnUnauthorized: true,
      );
    }

    final items = JsonUtils.asList(payload['data']);
    return items
        .map((item) => PharmacySummary.fromJson(JsonUtils.asMap(item)))
        .toList();
  }

  Future<PharmacyDetailModel> fetchPharmacyDetail({
    required String token,
    required int pharmacyId,
  }) async {
    final response = await _httpClient.get(
      _buildUri('pharmacies/$pharmacyId'),
      headers: _authorizedHeaders(token),
    );

    final payload = _decode(response);

    if (response.statusCode != 200) {
      _throwApiException(
        response: response,
        payload: payload,
        fallback: 'Failed to load pharmacy details.',
        clearSessionOnUnauthorized: true,
      );
    }

    return PharmacyDetailModel.fromJson(
      JsonUtils.asMap(payload['data']),
    );
  }

  Future<PharmacyDetailModel> createPharmacy({
    required String token,
    required String name,
    required String address,
    int? districtId,
    required String ownerName,
    required String ownerPhone,
    String? ownerQualification,
    String? practiceStatus,
    required String licenseStatus,
    String? licenseNumber,
    String? issueDate,
    String? expiryDate,
    String? notes,
  }) async {
    final response = await _httpClient.post(
      _buildUri('pharmacies'),
      headers: {
        ..._authorizedHeaders(token),
        'Content-Type': 'application/json',
      },
      body: jsonEncode(
        _buildPharmacyPayload(
          name: name,
          address: address,
          districtId: districtId,
          ownerName: ownerName,
          ownerPhone: ownerPhone,
          ownerQualification: ownerQualification,
          practiceStatus: practiceStatus,
          licenseStatus: licenseStatus,
          licenseNumber: licenseNumber,
          issueDate: issueDate,
          expiryDate: expiryDate,
          notes: notes,
        ),
      ),
    );

    final payload = _decode(response);

    if (response.statusCode != 201) {
      _throwApiException(
        response: response,
        payload: payload,
        fallback: 'Failed to create pharmacy.',
        clearSessionOnUnauthorized: true,
      );
    }

    return PharmacyDetailModel.fromJson(
      JsonUtils.asMap(payload['data']),
    );
  }

  Future<PharmacyDetailModel> updatePharmacy({
    required String token,
    required int pharmacyId,
    required String name,
    required String address,
    int? districtId,
    required String ownerName,
    required String ownerPhone,
    String? ownerQualification,
    String? practiceStatus,
    required String licenseStatus,
    String? licenseNumber,
    String? issueDate,
    String? expiryDate,
    String? notes,
  }) async {
    final response = await _httpClient.put(
      _buildUri('pharmacies/$pharmacyId'),
      headers: {
        ..._authorizedHeaders(token),
        'Content-Type': 'application/json',
      },
      body: jsonEncode(
        _buildPharmacyPayload(
          name: name,
          address: address,
          districtId: districtId,
          ownerName: ownerName,
          ownerPhone: ownerPhone,
          ownerQualification: ownerQualification,
          practiceStatus: practiceStatus,
          licenseStatus: licenseStatus,
          licenseNumber: licenseNumber,
          issueDate: issueDate,
          expiryDate: expiryDate,
          notes: notes,
        ),
      ),
    );

    final payload = _decode(response);

    if (response.statusCode != 200) {
      _throwApiException(
        response: response,
        payload: payload,
        fallback: 'Failed to update pharmacy.',
        clearSessionOnUnauthorized: true,
      );
    }

    return PharmacyDetailModel.fromJson(
      JsonUtils.asMap(payload['data']),
    );
  }

  Future<List<ViolationSummary>> fetchViolations({
    required String token,
    String? status,
    String? search,
  }) async {
    final queryParameters = <String, String>{'per_page': '100'};

    final normalizedStatus = status?.trim();
    if (normalizedStatus != null &&
        normalizedStatus.isNotEmpty &&
        normalizedStatus != 'all') {
      queryParameters['status'] = normalizedStatus;
    }

    final normalizedSearch = search?.trim();
    if (normalizedSearch != null && normalizedSearch.isNotEmpty) {
      queryParameters['search'] = normalizedSearch;
    }

    final response = await _httpClient.get(
      _buildUri('violations', queryParameters),
      headers: _authorizedHeaders(token),
    );

    final payload = _decode(response);

    if (response.statusCode != 200) {
      _throwApiException(
        response: response,
        payload: payload,
        fallback: 'Failed to load violations.',
        clearSessionOnUnauthorized: true,
      );
    }

    final items = JsonUtils.asList(payload['data']);
    return items
        .map((item) => ViolationSummary.fromJson(JsonUtils.asMap(item)))
        .toList();
  }

  Future<void> logout(String token) async {
    final response = await _httpClient.post(
      _buildUri('auth/logout'),
      headers: _authorizedHeaders(token),
    );

    if (response.statusCode != 200) {
      final payload = _decode(response);
      _throwApiException(
        response: response,
        payload: payload,
        fallback: 'Logout failed.',
        clearSessionOnUnauthorized: true,
      );
    }
  }

  Map<String, String> _authorizedHeaders(String token) {
    return {'Accept': 'application/json', 'Authorization': 'Bearer $token'};
  }

  Map<String, dynamic> _buildPharmacyPayload({
    required String name,
    required String address,
    int? districtId,
    required String ownerName,
    required String ownerPhone,
    String? ownerQualification,
    String? practiceStatus,
    required String licenseStatus,
    String? licenseNumber,
    String? issueDate,
    String? expiryDate,
    String? notes,
  }) {
    return {
      'name': name.trim(),
      'address': address.trim(),
      'district_id': districtId,
      'owner_name': ownerName.trim(),
      'owner_phone': ownerPhone.trim(),
      'owner_qualification': _nullableTrim(ownerQualification),
      'practice_status': _nullableTrim(practiceStatus),
      'license_status': licenseStatus.trim(),
      'license_number': _nullableTrim(licenseNumber),
      'issue_date': _nullableTrim(issueDate),
      'expiry_date': _nullableTrim(expiryDate),
      'notes': _nullableTrim(notes),
    };
  }

  String? _nullableTrim(String? value) {
    final normalized = value?.trim();
    if (normalized == null || normalized.isEmpty) {
      return null;
    }

    return normalized;
  }

  Never _throwApiException({
    required http.Response response,
    required Map<String, dynamic> payload,
    required String fallback,
    bool clearSessionOnUnauthorized = false,
  }) {
    final isUnauthorized =
        response.statusCode == 401 || response.statusCode == 403;

    if (clearSessionOnUnauthorized &&
        isUnauthorized &&
        AppSession.instance.isAuthenticated) {
      AppSession.instance.clear();
    }

    throw ApiException(_extractMessage(payload, fallback: fallback));
  }

  Map<String, dynamic> _decode(http.Response response) {
    if (response.body.isEmpty) {
      return <String, dynamic>{};
    }

    final decoded = jsonDecode(response.body);
    return JsonUtils.asMap(decoded);
  }

  String _extractMessage(
    Map<String, dynamic> payload, {
    required String fallback,
  }) {
    final message = payload['message'];
    if (message is String && message.trim().isNotEmpty) {
      return message;
    }

    final errors = payload['errors'];
    if (errors is Map<String, dynamic>) {
      for (final value in errors.values) {
        if (value is List && value.isNotEmpty) {
          return value.first.toString();
        }
      }
    }

    return fallback;
  }
}
