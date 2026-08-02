import 'package:pharma/core/utils/json_utils.dart';

class PharmacyDetailModel {
  final int id;
  final String name;
  final String address;
  final int? districtId;
  final String? districtName;
  final PharmacyOwner owner;
  final PharmacyLicense license;
  final String? notes;
  final int violationCount;
  final List<PharmacyEmployee> employees;
  final List<PharmacyViolation> violations;

  const PharmacyDetailModel({
    required this.id,
    required this.name,
    required this.address,
    required this.owner,
    required this.license,
    required this.violationCount,
    required this.employees,
    required this.violations,
    this.districtId,
    this.districtName,
    this.notes,
  });

  factory PharmacyDetailModel.fromJson(Map<String, dynamic> json) {
    final district = JsonUtils.asMap(json['district']);
    final owner = JsonUtils.asMap(json['owner']);
    final license = JsonUtils.asMap(json['license']);
    final employees = JsonUtils.asList(json['employees']);
    final violations = JsonUtils.asList(json['violations']);

    return PharmacyDetailModel(
      id: JsonUtils.asInt(json['id']),
      name: JsonUtils.asString(json['name']),
      address: JsonUtils.asString(json['address']),
      districtId: JsonUtils.asNullableInt(district['id']),
      districtName: JsonUtils.asNullableString(district['name']),
      owner: PharmacyOwner.fromJson(owner),
      license: PharmacyLicense.fromJson(license),
      notes: JsonUtils.asNullableString(json['notes']),
      violationCount: JsonUtils.asInt(json['violation_count']),
      employees: employees
          .map(
            (employee) => PharmacyEmployee.fromJson(JsonUtils.asMap(employee)),
          )
          .toList(),
      violations: violations
          .map(
            (violation) => PharmacyViolation.fromJson(JsonUtils.asMap(violation)),
          )
          .toList(),
    );
  }
}

class PharmacyOwner {
  final String name;
  final String? phone;
  final String? qualification;
  final String? practiceStatus;

  const PharmacyOwner({
    required this.name,
    this.phone,
    this.qualification,
    this.practiceStatus,
  });

  factory PharmacyOwner.fromJson(Map<String, dynamic> json) {
    return PharmacyOwner(
      name: JsonUtils.asString(json['name']),
      phone: JsonUtils.asNullableString(json['phone']),
      qualification: JsonUtils.asNullableString(json['qualification']),
      practiceStatus: JsonUtils.asNullableString(json['practice_status']),
    );
  }
}

class PharmacyLicense {
  final String status;
  final String statusLabel;
  final String? number;
  final String? issueDate;
  final String? expiryDate;

  const PharmacyLicense({
    required this.status,
    required this.statusLabel,
    this.number,
    this.issueDate,
    this.expiryDate,
  });

  factory PharmacyLicense.fromJson(Map<String, dynamic> json) {
    return PharmacyLicense(
      status: JsonUtils.asString(json['status']),
      statusLabel: JsonUtils.asString(json['status_label']),
      number: JsonUtils.asNullableString(json['number']),
      issueDate: JsonUtils.asNullableString(json['issue_date']),
      expiryDate: JsonUtils.asNullableString(json['expiry_date']),
    );
  }
}

class PharmacyEmployee {
  final int id;
  final String name;
  final String? qualification;
  final String? phone;

  const PharmacyEmployee({
    required this.id,
    required this.name,
    this.qualification,
    this.phone,
  });

  factory PharmacyEmployee.fromJson(Map<String, dynamic> json) {
    return PharmacyEmployee(
      id: JsonUtils.asInt(json['id']),
      name: JsonUtils.asString(json['name']),
      qualification: JsonUtils.asNullableString(json['qualification']),
      phone: JsonUtils.asNullableString(json['phone']),
    );
  }
}

class PharmacyViolation {
  final int id;
  final String? violationNumber;
  final String? typeName;
  final String severityLabel;
  final String statusLabel;
  final String? description;
  final String? actionTaken;
  final DateTime? createdAt;

  const PharmacyViolation({
    required this.id,
    required this.severityLabel,
    required this.statusLabel,
    this.violationNumber,
    this.typeName,
    this.description,
    this.actionTaken,
    this.createdAt,
  });

  factory PharmacyViolation.fromJson(Map<String, dynamic> json) {
    final type = JsonUtils.asMap(json['type']);

    return PharmacyViolation(
      id: JsonUtils.asInt(json['id']),
      violationNumber: JsonUtils.asNullableString(json['violation_number']),
      typeName: JsonUtils.asNullableString(type['name']),
      severityLabel: JsonUtils.asString(json['severity_label']),
      statusLabel: JsonUtils.asString(json['status_label']),
      description: JsonUtils.asNullableString(json['description']),
      actionTaken: JsonUtils.asNullableString(json['action_taken']),
      createdAt: JsonUtils.asDateTime(json['created_at']),
    );
  }
}
