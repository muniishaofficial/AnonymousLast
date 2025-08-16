class Category {
  final String id;
  final String label;
  final List<String> includes;

  const Category({
    required this.id,
    required this.label,
    required this.includes,
  });

  static const List<Category> categories = [
    Category(
      id: 'MENTAL_HEALTH',
      label: 'Mental Health',
      includes: ['Depression', 'Anxiety', 'Trauma', 'Stress'],
    ),
    Category(
      id: 'GENDER_BASED_VIOLENCE',
      label: 'Gender-Based Violence (GBV)',
      includes: ['Domestic Abuse', 'Sexual Violence', 'Marital Rape'],
    ),
    Category(
      id: 'FGM_AND_REPRODUCTIVE_HEALTH',
      label: 'FGM & Reproductive Health',
      includes: ['FGM Recovery', 'Menstrual Health', 'Sexual Health'],
    ),
    Category(
      id: 'EARLY_MARRIAGE_AND_MOTHERHOOD',
      label: 'Early Marriage & Motherhood',
      includes: [
        'Underage Marriage',
        'Teen Pregnancy',
        'Motherhood Challenges'
      ],
    ),
    Category(
      id: 'FAMILY_AND_PARENTING',
      label: 'Family & Parenting',
      includes: [
        'Parent-Child Conflict',
        'Single Parenthood',
        'Marriage Issues'
      ],
    ),
    Category(
      id: 'SELF_CONFIDENCE_AND_EMPOWERMENT',
      label: 'Self-Confidence & Empowerment',
      includes: ['Low Self-Esteem', 'Assertiveness', 'Personal Growth'],
    ),
    Category(
      id: 'SPIRITUAL_AND_COMMUNITY_SUPPORT',
      label: 'Spiritual & Community Support',
      includes: ['Faith-Based Healing', 'Reintegration', 'Social Belonging'],
    ),
  ];

  static Category? fromId(String? id) {
    if (id == null) return null;
    return categories.firstWhere(
      (category) => category.id == id,
      orElse: () => throw Exception('Invalid category ID: $id'),
    );
  }
}
