<?php

namespace Sunnysideup\PasswordSaver\Model\Fields;

use SilverStripe\Forms\FormField;
use BadMethodCallException;
use SilverStripe\Core\Convert;
use SilverStripe\ORM\DataObject;
use SilverStripe\ORM\FieldType\DBVarchar;
use Sunnysideup\PasswordSaver\Form\ClientSidePasswordField;
use Sunnysideup\UUID\Api\HashCreator;

class DBClientSidePassword extends DBVarchar
{
    protected $fieldLength = 7;

    private static $casting = [
        'FormGet' => 'HTMLText',
        'FormSet' => 'HTMLText',
    ];

    public function __construct($name = null, $size = 7, $options = [])
    {
        if ((int) $size) {
            $this->fieldLength = (int) $size;
        }

        parent::__construct($name, $size, $options);
    }

    public static function get_unique_value(?int $size = 7): string
    {
        if (! $size) {
            $size = 7;
        }

        return HashCreator::generate_hash($size);
    }

    /**
     * Remove ugly parts of a url to make it nice.
     */
    public function Nice()
    {
        return $this->value;
    }

    /**
     * Scaffold the ExternalURLField for this ExternalURL.
     *
     * @param null|mixed $title
     * @param null|mixed $params
     */
    public function scaffoldFormField(?string $title = null, array $params = []): ?FormField
    {
        return ClientSidePasswordField::create($this->name, $title);
    }

    public function forTemplate(): string
    {
        if ($this->value) {
            return $this->Nice();
        }

        return '(no code available)';
    }

    /**
     * Saves this field to the given data object.
     *
     * @param DataObject $dataObject
     */
    public function saveInto($dataObject): void
    {
        $fieldName = $this->name;
        if (empty($fieldName)) {
            throw new BadMethodCallException(
                "DBField::saveInto() Called on a nameless '" . static::class . "' object"
            );
        }

        if (! $dataObject->{$fieldName}) {
            $dataObject->{$fieldName} = self::get_unique_value($this->fieldLength);
        }

        $length = strlen($dataObject->{$fieldName});
        if ($length < $this->fieldLength) {
            $dataObject->{$fieldName} .= self::get_unique_value($this->fieldLength - $length);
        }

        if ($length > $this->fieldLength) {
            $dataObject->{$fieldName} = substr($dataObject->{$fieldName}, 0, $this->fieldLength);
        }
    }

    public function FormGet(string $link, ?string $name = 'get'): string
    {
        return $this->formInner($link, $name);
    }

    public function FormSet(string $link, ?string $name = 'set'): string
    {
        return $this->formInner($link, $name);
    }

    protected function formInner(string $link, string $name): string
    {
        $link = Convert::raw2att($link);
        $value = Convert::raw2att((string) $this->value);

        return '
            <form method="post" action="' . $link . '" class="password-getter-setter-form" formtarget="_blank" target="_blank" rel="noreferrer noopener">
                <input type="hidden" value="' . $value . '" name="Code" />
                <button type="submit" />' . $name . '</button>
            </form>
        ';
    }
}
