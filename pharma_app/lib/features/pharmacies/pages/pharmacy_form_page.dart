import 'package:flutter/material.dart';
import 'package:pharma/core/session/app_session.dart';
import 'package:pharma/core/models/district_option.dart';
import 'package:pharma/core/models/pharmacy_detail.dart';
import 'package:pharma/core/services/laravel_api_client.dart';

class PharmacyFormPage extends StatefulWidget {
  const PharmacyFormPage.create({super.key})
    : initialPharmacy = null,
      pageTitle = 'إضافة صيدلية جديدة',
      submitLabel = 'إنشاء الصيدلية';

  const PharmacyFormPage.edit({
    super.key,
    required this.initialPharmacy,
  }) : pageTitle = 'تعديل بيانات الصيدلية',
       submitLabel = 'حفظ التعديلات';

  final PharmacyDetailModel? initialPharmacy;
  final String pageTitle;
  final String submitLabel;

  bool get isEditing => initialPharmacy != null;

  @override
  State<PharmacyFormPage> createState() => _PharmacyFormPageState();
}

class _PharmacyFormPageState extends State<PharmacyFormPage> {
  final _formKey = GlobalKey<FormState>();
  final _apiClient = LaravelApiClient();

  late final TextEditingController _nameController;
  late final TextEditingController _addressController;
  late final TextEditingController _ownerNameController;
  late final TextEditingController _ownerPhoneController;
  late final TextEditingController _ownerQualificationController;
  late final TextEditingController _licenseNumberController;
  late final TextEditingController _notesController;

  final List<_LicenseStatusOption> _licenseOptions = const [
    _LicenseStatusOption(value: 'active', label: 'مرخص'),
    _LicenseStatusOption(value: 'pending', label: 'قيد المعاملة'),
    _LicenseStatusOption(value: 'new', label: 'جديد'),
    _LicenseStatusOption(value: 'expired', label: 'منتهي'),
  ];

  final List<_PracticeStatusOption> _practiceOptions = const [
    _PracticeStatusOption(value: 'exist', label: 'يوجد'),
    _PracticeStatusOption(value: 'none', label: 'لا يوجد'),
  ];

  List<DistrictOption> _districts = const [];
  int? _selectedDistrictId;
  String? _practiceStatus;
  late String _licenseStatus;
  DateTime? _issueDate;
  DateTime? _expiryDate;
  bool _isLoadingDistricts = true;
  bool _isSubmitting = false;
  String? _districtError;

  @override
  void initState() {
    super.initState();
    final pharmacy = widget.initialPharmacy;
    _nameController = TextEditingController(text: pharmacy?.name ?? '');
    _addressController = TextEditingController(text: pharmacy?.address ?? '');
    _ownerNameController = TextEditingController(
      text: pharmacy?.owner.name ?? '',
    );
    _ownerPhoneController = TextEditingController(
      text: pharmacy?.owner.phone ?? '',
    );
    _ownerQualificationController = TextEditingController(
      text: pharmacy?.owner.qualification ?? '',
    );
    _licenseNumberController = TextEditingController(
      text: pharmacy?.license.number ?? '',
    );
    _notesController = TextEditingController(text: pharmacy?.notes ?? '');
    _selectedDistrictId = pharmacy?.districtId;
    _practiceStatus = pharmacy?.owner.practiceStatus;
    _licenseStatus = pharmacy?.license.status.isNotEmpty == true
        ? pharmacy!.license.status
        : 'active';
    _issueDate = _parseDate(pharmacy?.license.issueDate);
    _expiryDate = _parseDate(pharmacy?.license.expiryDate);
    _loadDistricts();
  }

  @override
  void dispose() {
    _nameController.dispose();
    _addressController.dispose();
    _ownerNameController.dispose();
    _ownerPhoneController.dispose();
    _ownerQualificationController.dispose();
    _licenseNumberController.dispose();
    _notesController.dispose();
    super.dispose();
  }

  Future<void> _loadDistricts() async {
    final token = AppSession.instance.token;
    if (token == null) {
      setState(() {
        _districtError = 'انتهت الجلسة، يرجى تسجيل الدخول من جديد.';
        _isLoadingDistricts = false;
      });
      return;
    }

    setState(() {
      _isLoadingDistricts = true;
      _districtError = null;
    });

    try {
      final districts = await _apiClient.fetchDistricts(token: token);
      if (!mounted) {
        return;
      }

      setState(() {
        _districts = districts;
        final hasSelectedDistrict = districts.any(
          (district) => district.id == _selectedDistrictId,
        );
        if (!hasSelectedDistrict) {
          _selectedDistrictId = null;
        }
        _isLoadingDistricts = false;
      });
    } on ApiException catch (error) {
      if (!mounted) {
        return;
      }

      setState(() {
        _districtError = error.message;
        _isLoadingDistricts = false;
      });
    } catch (error) {
      if (!mounted) {
        return;
      }

      setState(() {
        _districtError = 'تعذر تحميل قائمة المناطق: $error';
        _isLoadingDistricts = false;
      });
    }
  }

  Future<void> _pickDate({
    required DateTime? currentValue,
    required ValueChanged<DateTime?> onChanged,
  }) async {
    final now = DateTime.now();
    final picked = await showDatePicker(
      context: context,
      initialDate: currentValue ?? now,
      firstDate: DateTime(now.year - 30),
      lastDate: DateTime(now.year + 30),
    );

    if (picked == null) {
      return;
    }

    onChanged(picked);
  }

  Future<void> _submit() async {
    if (_isSubmitting || !_formKey.currentState!.validate()) {
      return;
    }

    final token = AppSession.instance.token;
    if (token == null) {
      _showSnackBar(
        'انتهت الجلسة، يرجى تسجيل الدخول من جديد.',
        isError: true,
      );
      return;
    }

    setState(() {
      _isSubmitting = true;
    });

    try {
      if (widget.isEditing) {
        await _apiClient.updatePharmacy(
          token: token,
          pharmacyId: widget.initialPharmacy!.id,
          name: _nameController.text,
          address: _addressController.text,
          districtId: _selectedDistrictId,
          ownerName: _ownerNameController.text,
          ownerPhone: _ownerPhoneController.text,
          ownerQualification: _ownerQualificationController.text,
          practiceStatus: _practiceStatus,
          licenseStatus: _licenseStatus,
          licenseNumber: _licenseNumberController.text,
          issueDate: _formatDate(_issueDate),
          expiryDate: _formatDate(_expiryDate),
          notes: _notesController.text,
        );
      } else {
        await _apiClient.createPharmacy(
          token: token,
          name: _nameController.text,
          address: _addressController.text,
          districtId: _selectedDistrictId,
          ownerName: _ownerNameController.text,
          ownerPhone: _ownerPhoneController.text,
          ownerQualification: _ownerQualificationController.text,
          practiceStatus: _practiceStatus,
          licenseStatus: _licenseStatus,
          licenseNumber: _licenseNumberController.text,
          issueDate: _formatDate(_issueDate),
          expiryDate: _formatDate(_expiryDate),
          notes: _notesController.text,
        );
      }

      if (!mounted) {
        return;
      }

      _showSnackBar(
        widget.isEditing
            ? 'تم تحديث بيانات الصيدلية بنجاح.'
            : 'تم إنشاء الصيدلية بنجاح.',
      );
      Navigator.of(context).pop(true);
    } on ApiException catch (error) {
      if (!mounted) {
        return;
      }

      _showSnackBar(error.message, isError: true);
    } catch (error) {
      if (!mounted) {
        return;
      }

      _showSnackBar('تعذر حفظ بيانات الصيدلية: $error', isError: true);
    } finally {
      if (mounted) {
        setState(() {
          _isSubmitting = false;
        });
      }
    }
  }

  void _showSnackBar(String message, {bool isError = false}) {
    ScaffoldMessenger.of(context).showSnackBar(
      SnackBar(
        content: Text(message),
        backgroundColor: isError ? const Color(0xFFC62828) : Colors.green,
      ),
    );
  }

  DateTime? _parseDate(String? value) {
    if (value == null || value.trim().isEmpty) {
      return null;
    }

    return DateTime.tryParse(value);
  }

  String? _formatDate(DateTime? value) {
    if (value == null) {
      return null;
    }

    final month = value.month.toString().padLeft(2, '0');
    final day = value.day.toString().padLeft(2, '0');
    return '${value.year}-$month-$day';
  }

  InputDecoration _inputDecoration({
    required String label,
    String? hint,
    IconData? icon,
    Widget? suffixIcon,
  }) {
    return InputDecoration(
      labelText: label,
      hintText: hint,
      prefixIcon: icon == null ? null : Icon(icon),
      suffixIcon: suffixIcon,
      border: OutlineInputBorder(borderRadius: BorderRadius.circular(16)),
    );
  }

  @override
  Widget build(BuildContext context) {
    final theme = Theme.of(context);

    return Directionality(
      textDirection: TextDirection.rtl,
      child: Scaffold(
        appBar: AppBar(
          title: Text(widget.pageTitle),
          centerTitle: true,
        ),
        body: SafeArea(
          child: Form(
            key: _formKey,
            child: ListView(
              padding: const EdgeInsets.fromLTRB(16, 16, 16, 32),
              children: [
                _SectionCard(
                  title: 'بيانات الصيدلية',
                  child: Column(
                    children: [
                      TextFormField(
                        controller: _nameController,
                        decoration: _inputDecoration(
                          label: 'اسم الصيدلية',
                          hint: 'مثال: صيدلية الشفاء',
                          icon: Icons.local_pharmacy_outlined,
                        ),
                        textInputAction: TextInputAction.next,
                        validator: (value) {
                          if (value == null || value.trim().isEmpty) {
                            return 'يرجى إدخال اسم الصيدلية.';
                          }
                          return null;
                        },
                      ),
                      const SizedBox(height: 14),
                      TextFormField(
                        controller: _addressController,
                        decoration: _inputDecoration(
                          label: 'العنوان',
                          hint: 'المدينة، الحي، أو العنوان التفصيلي',
                          icon: Icons.location_on_outlined,
                        ),
                        textInputAction: TextInputAction.next,
                        validator: (value) {
                          if (value == null || value.trim().isEmpty) {
                            return 'يرجى إدخال عنوان الصيدلية.';
                          }
                          return null;
                        },
                      ),
                      const SizedBox(height: 14),
                      DropdownButtonFormField<int?>(
                        value: _selectedDistrictId,
                        decoration: _inputDecoration(
                          label: 'المنطقة',
                          icon: Icons.map_outlined,
                        ),
                        items: [
                          const DropdownMenuItem<int?>(
                            value: null,
                            child: Text('بدون تحديد'),
                          ),
                          ..._districts.map(
                            (district) => DropdownMenuItem<int?>(
                              value: district.id,
                              child: Text(district.name),
                            ),
                          ),
                        ],
                        onChanged: _isLoadingDistricts
                            ? null
                            : (value) {
                                setState(() {
                                  _selectedDistrictId = value;
                                });
                              },
                      ),
                      if (_isLoadingDistricts) ...[
                        const SizedBox(height: 10),
                        const LinearProgressIndicator(),
                      ],
                      if (_districtError != null) ...[
                        const SizedBox(height: 10),
                        _InlineErrorBanner(
                          message: _districtError!,
                          onRetry: _loadDistricts,
                        ),
                      ],
                    ],
                  ),
                ),
                const SizedBox(height: 16),
                _SectionCard(
                  title: 'بيانات المالك',
                  child: Column(
                    children: [
                      TextFormField(
                        controller: _ownerNameController,
                        decoration: _inputDecoration(
                          label: 'اسم المالك',
                          icon: Icons.person_outline_rounded,
                        ),
                        textInputAction: TextInputAction.next,
                        validator: (value) {
                          if (value == null || value.trim().isEmpty) {
                            return 'يرجى إدخال اسم المالك.';
                          }
                          return null;
                        },
                      ),
                      const SizedBox(height: 14),
                      TextFormField(
                        controller: _ownerPhoneController,
                        decoration: _inputDecoration(
                          label: 'رقم الهاتف',
                          icon: Icons.phone_outlined,
                        ),
                        keyboardType: TextInputType.phone,
                        textInputAction: TextInputAction.next,
                        validator: (value) {
                          if (value == null || value.trim().isEmpty) {
                            return 'يرجى إدخال رقم هاتف المالك.';
                          }
                          return null;
                        },
                      ),
                      const SizedBox(height: 14),
                      TextFormField(
                        controller: _ownerQualificationController,
                        decoration: _inputDecoration(
                          label: 'المؤهل العلمي',
                          icon: Icons.school_outlined,
                        ),
                        textInputAction: TextInputAction.next,
                      ),
                      const SizedBox(height: 14),
                      DropdownButtonFormField<String?>(
                        value: _practiceStatus,
                        decoration: _inputDecoration(
                          label: 'حالة المزاولة',
                          icon: Icons.badge_outlined,
                        ),
                        items: [
                          const DropdownMenuItem<String?>(
                            value: null,
                            child: Text('غير محدد'),
                          ),
                          ..._practiceOptions.map(
                            (option) => DropdownMenuItem<String?>(
                              value: option.value,
                              child: Text(option.label),
                            ),
                          ),
                        ],
                        onChanged: (value) {
                          setState(() {
                            _practiceStatus = value;
                          });
                        },
                      ),
                    ],
                  ),
                ),
                const SizedBox(height: 16),
                _SectionCard(
                  title: 'بيانات الترخيص',
                  child: Column(
                    children: [
                      DropdownButtonFormField<String>(
                        value: _licenseStatus,
                        decoration: _inputDecoration(
                          label: 'حالة الترخيص',
                          icon: Icons.verified_outlined,
                        ),
                        items: _licenseOptions
                            .map(
                              (option) => DropdownMenuItem<String>(
                                value: option.value,
                                child: Text(option.label),
                              ),
                            )
                            .toList(),
                        onChanged: (value) {
                          if (value == null) {
                            return;
                          }

                          setState(() {
                            _licenseStatus = value;
                          });
                        },
                      ),
                      const SizedBox(height: 14),
                      TextFormField(
                        controller: _licenseNumberController,
                        decoration: _inputDecoration(
                          label: 'رقم الترخيص',
                          icon: Icons.confirmation_number_outlined,
                        ),
                        textInputAction: TextInputAction.next,
                      ),
                      const SizedBox(height: 14),
                      Row(
                        children: [
                          Expanded(
                            child: TextFormField(
                              readOnly: true,
                              decoration: _inputDecoration(
                                label: 'تاريخ الإصدار',
                                hint: _formatDate(_issueDate),
                                icon: Icons.calendar_month_outlined,
                                suffixIcon: IconButton(
                                  onPressed: () {
                                    _pickDate(
                                      currentValue: _issueDate,
                                      onChanged: (value) {
                                        setState(() {
                                          _issueDate = value;
                                        });
                                      },
                                    );
                                  },
                                  icon: const Icon(Icons.event_outlined),
                                ),
                              ),
                            ),
                          ),
                          const SizedBox(width: 12),
                          Expanded(
                            child: TextFormField(
                              readOnly: true,
                              decoration: _inputDecoration(
                                label: 'تاريخ الانتهاء',
                                hint: _formatDate(_expiryDate),
                                icon: Icons.event_busy_outlined,
                                suffixIcon: IconButton(
                                  onPressed: () {
                                    _pickDate(
                                      currentValue: _expiryDate,
                                      onChanged: (value) {
                                        setState(() {
                                          _expiryDate = value;
                                        });
                                      },
                                    );
                                  },
                                  icon: const Icon(Icons.event_available_outlined),
                                ),
                              ),
                              validator: (_) {
                                if (_issueDate != null &&
                                    _expiryDate != null &&
                                    _expiryDate!.isBefore(_issueDate!)) {
                                  return 'تاريخ الانتهاء يجب أن يكون بعد تاريخ الإصدار.';
                                }
                                return null;
                              },
                            ),
                          ),
                        ],
                      ),
                    ],
                  ),
                ),
                const SizedBox(height: 16),
                _SectionCard(
                  title: 'ملاحظات',
                  child: TextFormField(
                    controller: _notesController,
                    decoration: _inputDecoration(
                      label: 'ملاحظات إضافية',
                      icon: Icons.sticky_note_2_outlined,
                    ),
                    maxLines: 4,
                    minLines: 3,
                  ),
                ),
                const SizedBox(height: 20),
                SizedBox(
                  height: 54,
                  child: FilledButton.icon(
                    onPressed: _isSubmitting ? null : _submit,
                    icon: _isSubmitting
                        ? const SizedBox(
                            width: 18,
                            height: 18,
                            child: CircularProgressIndicator(
                              strokeWidth: 2,
                              color: Colors.white,
                            ),
                          )
                        : Icon(
                            widget.isEditing
                                ? Icons.save_outlined
                                : Icons.add_business_outlined,
                          ),
                    label: Text(widget.submitLabel),
                  ),
                ),
                const SizedBox(height: 12),
                Text(
                  widget.isEditing
                      ? 'سيتم تحديث الصيدلية مباشرة في Laravel API.'
                      : 'سيتم إنشاء الصيدلية مباشرة في Laravel API.',
                  textAlign: TextAlign.center,
                  style: TextStyle(
                    color: theme.textTheme.bodyMedium?.color?.withValues(
                      alpha: 0.72,
                    ),
                  ),
                ),
              ],
            ),
          ),
        ),
      ),
    );
  }
}

class _SectionCard extends StatelessWidget {
  const _SectionCard({
    required this.title,
    required this.child,
  });

  final String title;
  final Widget child;

  @override
  Widget build(BuildContext context) {
    final theme = Theme.of(context);
    return Container(
      padding: const EdgeInsets.all(16),
      decoration: BoxDecoration(
        color: theme.colorScheme.surface,
        borderRadius: BorderRadius.circular(22),
        border: Border.all(color: theme.dividerColor),
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Text(
            title,
            style: TextStyle(
              fontSize: 17,
              fontWeight: FontWeight.w800,
              color: theme.colorScheme.onSurface,
            ),
          ),
          const SizedBox(height: 14),
          child,
        ],
      ),
    );
  }
}

class _InlineErrorBanner extends StatelessWidget {
  const _InlineErrorBanner({
    required this.message,
    required this.onRetry,
  });

  final String message;
  final VoidCallback onRetry;

  @override
  Widget build(BuildContext context) {
    return Container(
      width: double.infinity,
      padding: const EdgeInsets.all(12),
      decoration: BoxDecoration(
        color: const Color(0xFFFFEBEE),
        borderRadius: BorderRadius.circular(14),
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Text(
            message,
            style: const TextStyle(
              color: Color(0xFFC62828),
              fontWeight: FontWeight.w600,
            ),
          ),
          const SizedBox(height: 8),
          TextButton.icon(
            onPressed: onRetry,
            icon: const Icon(Icons.refresh_rounded),
            label: const Text('إعادة المحاولة'),
          ),
        ],
      ),
    );
  }
}

class _LicenseStatusOption {
  const _LicenseStatusOption({
    required this.value,
    required this.label,
  });

  final String value;
  final String label;
}

class _PracticeStatusOption {
  const _PracticeStatusOption({
    required this.value,
    required this.label,
  });

  final String value;
  final String label;
}
