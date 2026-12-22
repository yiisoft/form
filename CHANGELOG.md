# Yii Form Change Log

## 1.6.1 under development

- no changes in this release.

## 1.6.0 December 22, 2026

- New #376: Allow `ButtonField` instances in `ButtonGroup::buttons()` (@Mister-42)
- New #388: Add `beforeCheckbox()` and `afterCheckbox()` methods to `Checkbox` and `CheckboxList` fields (@vjik)
- New #388: Add `beforeRadio()` and `afterRadio()` methods to `RadioList` field (@vjik)
- New #399: Add `$themed` parameter to `ButtonGroup::buttonsData()` method (@Mister-42)
- Chg #404: Replace Psalm with PHPStan (@vjik)
- Enh #386: Bump minimal `yiisoft/html` version to `^4.2` (@vjik)
- Enh #392: Move `.meta-storm.xml` to the project root (@Mister-42)
- Enh #402: Remove unused `yiisoft/friendly-exception` dependency (@vjik)
- Enh #404: Narrow `PartsField::generateContent()` return type from `?string` to `string` (@vjik)
- Enh #404: Narrow `BaseField::begin()` return type from `?string` to `string` (@vjik)
- Enh #405: Add PHP 8.6 support (@vjik)

## 1.5.2 March 20, 2026

- Enh #384: Explicitly import functions and constants in "use" section (@mspirkov)
- Enh #386: Bump minimal `yiisoft/html` version to `3.13` and add support for `^4.0` (@vjik)

## 1.5.1 December 23, 2025

- Enh #383: Add PHP 8.5 support (@vjik)

## 1.5.0 November 05, 2025

- New #377: Add `Color` field (@samdark)
- Enh #379: Improve `Fieldset` field HTML markup (@vjik)
- Bug #379: Fix newline removal issues in input values (@vjik)

## 1.4.0 March 27, 2025

- Chg #370: Change PHP constraint in `composer.json` to `8.1 - 8.4` (@vjik)
- Enh #367: Improve "Bootstrap 5 Horizontal" theme for checkbox (@vjik)
- Enh #372: In `PartsFeild` class change `$beforeInput` and `$afterInput` properties' scope to protected (@vjik)
- Bug #371: Suppress all extra HTML for "Hidden" field (@vjik)

## 1.3.0 October 30, 2024

- New #366: Add `CheckboxList` methods: `checkboxWrapTag()`, `checkboxWrapAttributes()`, `checkboxWrapClass()`,
  `addCheckboxWrapClass()` and `checkboxLabelWrap()` (@vjik)
- New #366: Add `RadioList` methods: `radioWrapTag()`, `radioWrapAttributes()`, `radioWrapClass()`, `addRadioWrapClass`
  and `radioLabelWrap()` (@vjik)
- Enh #366: Improve HTML markup of checkbox and radio lists in Bootstrap 5 themes (@vjik)

## 1.2.0 October 09, 2024

- New #364: Add `Checkbox::labelPlacement()` method and mark `Checkbox::enclosedByLabel()` as deprecated (@vjik)

## 1.1.0 September 26, 2024

- Enh #363: Add backed enumeration value support to `Select` field (@vjik)

## 1.0.0 August 26, 2024

- Initial release.
