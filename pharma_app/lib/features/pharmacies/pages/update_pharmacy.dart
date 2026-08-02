import 'package:flutter/material.dart';
import 'package:pharma/core/models/pharmacy_detail.dart';
import 'package:pharma/features/pharmacies/pages/pharmacy_form_page.dart';

class UpdatePharmacy extends StatelessWidget {
  const UpdatePharmacy({
    super.key,
    required this.pharmacy,
  });

  final PharmacyDetailModel pharmacy;

  @override
  Widget build(BuildContext context) {
    return PharmacyFormPage.edit(initialPharmacy: pharmacy);
  }
}
