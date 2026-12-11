# Displaying labels

- [Blade](#blade)
- [Select options](#select-options)
- [API responses](#api-responses)
- [Notifications and other locales](#notifications-and-other-locales)

The examples use the enum `Status` from [translations](translations.md#language-files).

## Blade

The trait has `toHtml()`, which returns the label in the current locale escaped with `e()`. An enum implementing
`Htmlable` is therefore printed by Blade as its label:

```php
use Illuminate\Contracts\Support\Htmlable;
use JosefTraxler\LaravelEnumTranslator\TranslatableEnum;

enum Status: string implements Htmlable
{
    use TranslatableEnum;

    case Pending = 'pending';
    case InProgress = 'in_progress';
    case Completed = 'completed';
}
```

```blade
<span class="badge badge-{{ $order->status->value }}">{{ $order->status }}</span>
```

```html
<span class="badge badge-in_progress">In progress</span>
```

Blade does not escape an `Htmlable` again, so a label such as `Tom & Jerry` is printed as text, escaped once.
`trans()` returns the label unescaped.

> Without `implements Htmlable`, Blade prints the raw value of a backed enum (`in_progress`) and fails on a pure enum.
> Print the label with `{{ $order->status->trans() }}` there.

## Select options

`selectOptions()` returns the labels of all cases keyed by the value, or the name in a pure enum:

```php
Status::selectOptions(); // ['pending' => 'Pending', 'in_progress' => 'In progress', 'completed' => 'Completed']
Status::selectOptions(locale: 'de'); // ['pending' => 'Ausstehend', 'in_progress' => 'In Bearbeitung', 'completed' => 'Completed']
```

```blade
<select name="status">
    @foreach (Status::selectOptions() as $value => $label)
        <option value="{{ $value }}">{{ $label }}</option>
    @endforeach
</select>
```

Validate the submitted value with Laravel's `Rule::enum(Status::class)` rule.

## API responses

Return the value as the stable identifier for clients and the label for display:

```php
return [
    'status' => $order->status->value, // "in_progress"
    'label' => $order->status->trans(), // "In progress"
];
```

## Notifications and other locales

Laravel builds notifications and mailables for a recipient implementing `HasLocalePreference` in its preferred
locale, so `trans()` and Blade use it as the current locale. Elsewhere, e.g. in a text message sent from a job,
pass the locale of a recipient such as a `User` implementing `HasLocalePreference`:

```php
$label = $order->status->trans(locale: $user->preferredLocale());
```

---

[Documentation](README.md) · Next: [Filament](integrations/filament.md)
