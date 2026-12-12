<?php
namespace n2n\io\managed\val;

use n2n\validation\validator\impl\SimpleValidatorAdapter;
use n2n\l10n\Message;
use n2n\validation\plan\Validatable;
use n2n\util\magic\MagicContext;
use n2n\util\type\TypeConstraint;
use n2n\io\managed\File;
use n2n\util\type\CastUtils;
use n2n\validation\lang\ValidationMessages;
use n2n\validation\plan\ValidationContext;
use n2n\util\type\ArgUtils;


class FileMimeTypeAndExtensionValidator extends SimpleValidatorAdapter {
	
	function __construct(private array $mimeTypeSpecs, ?Message $errorMessage = null) {
		ArgUtils::valArray($this->mimeTypeSpecs, MimeTypeSpec::class);

		parent::__construct($errorMessage);
	}
	
	/**
	 * {@inheritdoc}
	 */
	protected function testSingle(Validatable $validatable, ValidationContext $validationContext, MagicContext $magicContext): bool {
		$file = $this->readSafeValue($validatable, TypeConstraint::createSimple(File::class));
		if (null !== $file) {
			CastUtils::assertTrue($file instanceof File);
		}

		return $file === null || FileValidationUtils::mimeTypeAndExtensionAllowed($file, $this->mimeTypeSpecs);
	}
	
	/**
	 * {@inheritdoc}
	 */
	protected function validateSingle(Validatable $validatable, ValidationContext $validationContext, MagicContext $magicContext): void {
		if ($this->testSingle($validatable, $validationContext, $magicContext)) {
			return;
		}

		$file = $this->readSafeValue($validatable, TypeConstraint::createSimple(File::class));
		CastUtils::assertTrue($file instanceof File);

		$validatable->addError(ValidationMessages::fileType($file,
				array_map(fn (MimeTypeSpec $s) => $s->__toString(), $this->mimeTypeSpecs),
				$this->readLabel($validatable)));
	}
}