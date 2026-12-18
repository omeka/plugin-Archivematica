<?php
class Archivematica_Form_Import extends Omeka_Form
{
    public function init()
    {
        parent::init();
        $this->setAttrib('enctype', 'multipart/form-data');

        // Zend can't render a file input with the default ViewHelper decorator
        $fileDecorators = $this->getDefaultElementDecorators();
        $fileDecorators[array_search('ViewHelper', $fileDecorators, true)] = 'File';
        $this->addElement('file', 'dip_file', [
            'label' => __('DIP File'),
            'description' => __('A DIP .tar file exported from Archivematica. The maximum file size is %s.', max_file_size()),
            'required' => true,
            'valueDisabled' => true,
            'accept' => '.tar',
            'data-max-file-size' => self::getMaxFileSizeBytes(),
            'data-size-error' => self::getSizeError(),
            'validators' => [['Extension', false, 'tar']],
            'decorators' => $fileDecorators,
        ]);
        $dipFile = $this->getElement('dip_file');
        $dipFile->getValidator('Extension')->setMessage(self::getExtensionError(), Zend_Validate_File_Extension::FALSE_EXTENSION);
        if (self::getMaxFileSizeBytes()) {
            $dipFile->addValidator('Size', false, self::getMaxFileSizeBytes());
            $dipFile->getValidator('Size')->setMessage(self::getSizeError(), Zend_Validate_File_Size::TOO_BIG);
        }
        $dipFile->getValidator('Upload')->setMessages([
            Zend_Validate_File_Upload::INI_SIZE => self::getSizeError(),
            Zend_Validate_File_Upload::FORM_SIZE => self::getSizeError(),
            Zend_Validate_File_Upload::NO_FILE => __('Choose a DIP .tar file to import.'),
        ]);
        $this->addElement('select', 'collection_id', [
            'label' => __('Collection'),
            'description' => __('Add new items to this collection.'),
            'multiOptions' => get_table_options('Collection'),
        ]);
        $this->addElement('checkbox', 'public', [
            'label' => __('Public'),
            'description' => __('Make new items public.'),
            'value' => true,
            'class' => 'checkbox',
        ]);
        $this->addElement('textarea', 'comment', [
            'label' => __('Comment'),
            'rows' => 4,
        ]);
    }

    public static function getExtensionError()
    {
        return __('The file must be a .tar file.');
    }

    public static function getSizeError()
    {
        return __('The file is too large to attach. The maximum file size is %s.', max_file_size());
    }

    // Same limits as max_file_size(), in bytes
    public static function getMaxFileSizeBytes()
    {
        $sizes = [ini_get('post_max_size'), ini_get('upload_max_filesize')];
        $config = Zend_Registry::get('bootstrap')->getResource('Config');
        if (isset($config->upload->maxFileSize)) {
            $sizes[] = $config->upload->maxFileSize;
        }
        $bytes = [];
        foreach ($sizes as $size) {
            $value = (int) $size;
            switch (strtolower(substr($size, -1))) {
                case 'g':
                    $value *= 1024;
                case 'm':
                    $value *= 1024;
                case 'k':
                    $value *= 1024;
            }
            if ($value > 0) {
                $bytes[] = $value;
            }
        }
        return $bytes ? min($bytes) : 0;
    }
}
