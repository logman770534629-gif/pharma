import 'package:pharma/core/utils/json_utils.dart';

class PharmacySummary {
  final int id;
  final String name;
  final String address;
  final String status;
  final String statusLabel;
  final String? districtName;
  final int violationCount;

  const PharmacySummary({
    required this.id,
    required this.name,
    required this.address,
    required this.status,
    required this.statusLabel,
    required this.violationCount,
    this.districtName,
  });

  factory PharmacySummary.fromJson(Map<String, dynamic> json) {
    final district = JsonUtils.asMap(json['district']);
    final license = JsonUtils.asMap(json['license']);

    return PharmacySummary(
      id: JsonUtils.asInt(json['id']),
      name: JsonUtils.asString(json['name']),
      address: JsonUtils.asString(json['address']),
      status: JsonUtils.asString(license['status']),
      statusLabel: JsonUtils.asString(license['status_label']),
      districtName: JsonUtils.asNullableString(district['name']),
      violationCount: JsonUtils.asInt(json['violation_count']),
    );
  }
}
