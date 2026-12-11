# Fallback labels

- [The source of the label](#the-source-of-the-label)
- [Conversion rules](#conversion-rules)

A case without the attribute [`#[Label]`](fixed-labels.md) and without a [translation](translations.md) gets a label
made from the enum itself. It is enough whenever the values or the names of the cases read well, e.g. in an internal
tool, and it keeps a case readable until its translation is written.

## The source of the label

The label of a string-backed enum is made from its value. The value of an int-backed enum means nothing to a reader,
so the label of an int-backed or pure enum is made from the name of the case. Translations are still looked up
by the value, see [keys](translations.md#int-backed-and-pure-enums).

```php
use JosefTraxler\LaravelEnumTranslator\TranslatableEnum;

enum Status: string
{
    use TranslatableEnum;

    case Pending = 'pending';
    case InProgress = 'in_progress';
    case Completed = 'completed';
}

enum Level: int
{
    use TranslatableEnum;

    case Beginner = 1;
    case UpperIntermediate = 2;
}

enum Feature
{
    use TranslatableEnum;

    case APIAccess;
    case SSO;
    case ExportPDFs;
}

Status::InProgress->trans(); // "In progress", from the value 'in_progress'
Level::UpperIntermediate->trans(); // "Upper Intermediate", from the name, not "2"
Feature::APIAccess->trans(); // "API Access"
Feature::SSO->trans(); // "SSO"
Feature::ExportPDFs->trans(); // "Export PDFs"
```

## Conversion rules

| Rule                                              | Example                                       |
|---------------------------------------------------|-----------------------------------------------|
| Underscores and dashes become spaces              | `in_progress`, `in-progress` → `In progress`  |
| Consecutive separators become a single space      | `in__progress` → `In progress`                |
| camelCase is split into words, keeping their case | `waitingForApproval` → `Waiting For Approval` |
| An acronym is split from the following word       | `XMLParser` → `XML Parser`                    |
| The plural `s` stays with the acronym             | `UserIDs` → `User IDs`                        |
| Uppercase words keep their case                   | `VAT_RATE` → `VAT RATE`                       |
| The first letter is uppercase                     | `pending` → `Pending`                         |
| A dot is kept                                     | `users.view` → `Users.view`                   |

---

[Documentation](README.md) · Next: [Displaying labels](displaying-labels.md)
