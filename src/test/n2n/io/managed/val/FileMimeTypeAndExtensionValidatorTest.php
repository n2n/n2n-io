<?php

namespace n2n\io\managed\val;

use PHPUnit\Framework\TestCase;
use n2n\io\test\IoTestEnv;
use n2n\io\managed\impl\FileFactory;
use n2n\validation\build\impl\Validate;
use n2n\util\magic\impl\MagicContexts;

class FileMimeTypeAndExtensionValidatorTest extends TestCase{

	function testValid(): void {
		$file = FileFactory::createFromFs(IoTestEnv::createImageFsPath('4x2.jpg'));

		$this->assertTrue(Validate
				::value($file)
				->val(FileValidators::mimeTypeAndExtension(MimeTypeSpec::arrayFromMap(['image/jpeg' => ['jpg', 'jpeg']])))
				->test(MagicContexts::simple([])));
		$this->assertTrue(Validate
				::value($file)
				->val(FileValidators::mimeTypeAndExtension(MimeTypeSpec::arrayFromMap(['image/jpeg' => ['jpg', 'jpeg']])))
				->exec(MagicContexts::simple([]))
				->isValid());

	}

	function testInvalid(): void {
		$file = FileFactory::createFromFs(IoTestEnv::createImageFsPath('4x2.jpg'));

		$this->assertFalse(Validate::value($file)
				->val(FileValidators::mimeTypeAndExtension(MimeTypeSpec::arrayFromMap(['image/jpeg' => ['notjpg', 'notjpeg']])))
				->test(MagicContexts::simple([])));
		$this->assertFalse(Validate
				::value($file)
				->val(FileValidators::mimeTypeAndExtension(MimeTypeSpec::arrayFromMap(['image/jpeg' => ['notjpg', 'notjpeg']])))
				->exec(MagicContexts::simple([]))->isValid());
		$this->assertFalse(Validate
				::value($file)
				->val(FileValidators::mimeTypeAndExtension(MimeTypeSpec::arrayFromMap(['image/png' => ['jpg', 'jpeg']])))
				->test(MagicContexts::simple([])));
		$this->assertFalse(Validate
				::value($file)
				->val(FileValidators::mimeTypeAndExtension(MimeTypeSpec::arrayFromMap(['image/png' => ['jpg', 'jpeg']])))
				->exec(MagicContexts::simple([]))->isValid());
	}
}