import 'package:pharma/core/utils/json_utils.dart';

class ViolationSummary {
  final int id;
  final String violationNumber;
  final int? pharmacyId;
  final String pharmacyName;
  final String typeName;
  final String severity;
  final String severityLabel;
  final String status;
  final String statusLabel;
  final String? description;
  final String? actionTaken;
  final DateTime? createdAt;
  final DateTime? closedAt;

  const ViolationSummary({
    required this.id,
    required this.violationNumber,
    required this.pharmacyName,
    required this.typeName,
    required this.severity,
    required this.severityLabel,
    required this.status,
    required this.statusLabel,
    this.pharmacyId,
    this.description,
    this.actionTaken,
    this.createdAt,
    this.closedAt,
  });

  factory ViolationSummary.fromJson(Map<String, dynamic> json) {
    final pharmacy = JsonUtils.asMap(json['pharmacy']);
    final type = JsonUtils.asMap(json['type']);

    return ViolationSummary(
      id: JsonUtils.asInt(json['id']),
      violationNumber: JsonUtils.asString(json['violation_number']),
      pharmacyId: JsonUtils.asNullableInt(pharmacy['id']),
      pharmacyName:
          JsonUtils.asNullableString(pharmacy['name']) ?? 'صيدلية غير معروفة',
      typeName: JsonUtils.asNullableString(type['name']) ?? 'مخالفة غير محددة',
      severity: JsonUtils.asString(json['severity']),
      severityLabel: JsonUtils.asString(json['severity_label']),
      status: JsonUtils.asString(json['status']),
      statusLabel: JsonUtils.asString(json['status_label']),
      description: JsonUtils.asNullableString(json['description']),
      actionTaken: JsonUtils.asNullableString(json['action_taken']),
      createdAt: JsonUtils.asDateTime(json['created_at']),
      closedAt: JsonUtils.asDateTime(json['closed_at']),
    );
  }
}
