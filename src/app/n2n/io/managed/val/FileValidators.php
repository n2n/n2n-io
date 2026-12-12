<?php 
namespace n2n\io\managed\val;

use n2n\l10n\Message;

class FileValidators {
	/**
	 * @deprecated security risk, use {@link self::mimeTypeAndExtension()}
	 */
	static function mimeType(array $allowedMimeTypes, $errorMessage = null): FileMimeTypeValidator {
		return new FileMimeTypeValidator($allowedMimeTypes, Message::build($errorMessage));
	}

	/**
	 * @deprecated security risk, use {@link self::mimeTypeAndExtension()}
	 */
	static function extension(array $allowedExtensions, $errorMessage = null): ExtensionValidator {
		return new ExtensionValidator($allowedExtensions, Message::build($errorMessage));
	}

	static function mimeTypeAndExtension(array $allowedMimeTypeSpecs, $errorMessage = null): FileMimeTypeAndExtensionValidator {
		return new FileMimeTypeAndExtensionValidator($allowedMimeTypeSpecs, Message::build($errorMessage));
	}
}