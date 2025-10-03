<?php

namespace App\Orchid\Fields;

use Orchid\Screen\Field;

class ColorNullable extends Field
{
    /**
     * The Blade view used to render the field.
     *
     * @var string
     */
    protected $view = 'orchid.fields.color-nullable';

    /**
     * Default attributes for the field.
     *
     * @var array
     */
    protected $attributes = [
        'class' => 'form-control',
        'type'  => 'color',
    ];

    /**
     * List of attributes available for the HTML tag.
     *
     * @var array
     */
    protected $inlineAttributes = [
        'accesskey',
        'autocomplete',
        'autofocus',
        'disabled',
        'form',
        'formaction',
        'formenctype',
        'formmethod',
        'formnovalidate',
        'formtarget',
        'list',
        'name',
        'readonly',
        'required',
        'tabindex',
        'type',
        'value',
        'placeholder',
    ];

    /**
     * Set the field type to color.
     *
     * @return self
     */
    public function type(): self
    {
        $this->set('type', 'color');

        return $this;
    }
}
