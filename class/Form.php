<?php
class Form
{
    private array $fields = [];
    private array $hiddenFields = [];
    private string $action;
    private string $submit;
    private ?string $cancelUrl;

    public function __construct(string $action = "", string $submit = "Submit Form", ?string $cancelUrl = null)
    {
        $this->action    = $action;
        $this->submit    = $submit;
        $this->cancelUrl = $cancelUrl;
    }

    public function addHidden(string $name, string $value): void
    {
        $this->hiddenFields[] = [
            "name"  => $name,
            "value" => $value
        ];
    }

    /**
     * Menambahkan field dinamis ke form
     * Mendukung: text, textarea, select, radio, checkbox, password, date, email, number
     */
    public function addField(
        string $name,
        string $label,
        string $type = "text",
        array $options = [],
        mixed $value = "",
        bool $required = false,
        array $attrs = []
    ): void {
        $allowed = ["text", "textarea", "select", "radio", "checkbox", "password", "date", "email", "number"];
        if (!in_array($type, $allowed, true)) {
            $type = "text";
        }
        $this->fields[] = [
            "name"     => $name,
            "label"    => $label,
            "type"     => $type,
            "options"  => $options,
            "value"    => $value,
            "required" => $required,
            "attrs"    => $attrs
        ];
    }

    private function e(mixed $value): string
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
    }

    private function buildAttrs(array $attrs, bool $required): string
    {
        $parts = [];
        if ($required) {
            $parts[] = "required";
        }
        foreach ($attrs as $k => $v) {
            if (is_bool($v)) {
                if ($v) $parts[] = $this->e($k);
            } else {
                $parts[] = $this->e($k) . '="' . $this->e($v) . '"';
            }
        }
        return $parts ? " " . implode(" ", $parts) : "";
    }

    public function displayForm(): void
    {
        echo '<form action="' . $this->e($this->action) . '" method="POST" class="oop-form">';
        foreach ($this->hiddenFields as $hf) {
            echo '<input type="hidden" name="' . $this->e($hf["name"]) . '" value="' . $this->e($hf["value"]) . '">';
        }
        echo '<table class="form-table">';
        foreach ($this->fields as $field) {
            $name     = $this->e($field["name"]);
            $val      = $field["value"];
            $required = $field["required"];
            $attrStr  = $this->buildAttrs($field["attrs"], $required);
            $reqMark  = $required ? ' <span class="req">*</span>' : '';

            echo '<tr>';
            echo '<th><label for="field_' . $name . '">' . $this->e($field["label"]) . $reqMark . '</label></th>';
            echo '<td>';

            switch ($field["type"]) {
                case "textarea":
                    echo '<textarea id="field_' . $name . '" name="' . $name . '" rows="4"' . $attrStr . '>' . $this->e($val) . '</textarea>';
                    break;

                case "select":
                    echo '<select id="field_' . $name . '" name="' . $name . '"' . $attrStr . '>';
                    foreach ($field["options"] as $v => $label) {
                        $selected = ((string)$val === (string)$v) ? ' selected' : '';
                        echo '<option value="' . $this->e($v) . '"' . $selected . '>' . $this->e($label) . '</option>';
                    }
                    echo '</select>';
                    break;

                case "radio":
                    echo '<div class="option-group">';
                    $first = true;
                    foreach ($field["options"] as $v => $label) {
                        $checked = ((string)$val === (string)$v) ? ' checked' : '';
                        $reqAttr = ($required && $first) ? ' required' : '';
                        $first   = false;
                        echo '<label class="inline-opt"><input type="radio" name="' . $name . '" value="' . $this->e($v) . '"' . $checked . $reqAttr . '> ' . $this->e($label) . '</label>';
                    }
                    echo '</div>';
                    break;

                case "checkbox":
                    echo '<div class="option-group">';
                    $selectedArr = is_array($val) ? array_map('strval', $val) : [];
                    foreach ($field["options"] as $v => $label) {
                        $checked = in_array((string)$v, $selectedArr, true) ? ' checked' : '';
                        echo '<label class="inline-opt"><input type="checkbox" name="' . $name . '[]" value="' . $this->e($v) . '"' . $checked . '> ' . $this->e($label) . '</label>';
                    }
                    echo '</div>';
                    break;

                case "password":
                    echo '<input id="field_' . $name . '" type="password" name="' . $name . '"' . $attrStr . '>';
                    break;

                default:
                    echo '<input id="field_' . $name . '" type="' . $this->e($field["type"]) . '" name="' . $name . '" value="' . $this->e($val) . '"' . $attrStr . '>';
                    break;
            }

            echo '</td></tr>';
        }
        echo '<tr><td></td><td>';
        echo '<button type="submit" class="btn">' . $this->e($this->submit) . '</button>';
        if ($this->cancelUrl !== null) {
            echo ' <a href="' . $this->e($this->cancelUrl) . '" class="btn btn-secondary">Batal</a>';
        }
        echo '</td></tr>';
        echo '</table></form>';
    }
}
