<?php 
namespace n2n\io\managed\val;

use n2n\io\managed\File;
use n2n\util\col\ArrayUtils;
use n2n\util\type\ArgUtils;

class FileValidationUtils {
	static function mimeTypeAllowed(File $file, array $allowedMimeTypes): bool {
		return ArrayUtils::inArrayLike($file->getFileSource()->getMimeType(),
				$allowedMimeTypes);
	}
	
	static function extensionAllowed(File $file, array $allowedExtensions): bool {
		return ArrayUtils::inArrayLike($file->getOriginalExtension(),
				$allowedExtensions);
	}

	static function mimeTypeAndExtensionAllowed(File $file, array $allowedMimeTypeSpecs): bool {
		ArgUtils::valArray($allowedMimeTypeSpecs, MimeTypeSpec::class);
		$mimeType = $file->getFileSource()->getMimeType();
		$extension = $file->getOriginalExtension();
		foreach ($allowedMimeTypeSpecs as $allowedMimeTypeSpec) {
			if ($allowedMimeTypeSpec->mimeType === $mimeType) {
				return in_array($extension, $allowedMimeTypeSpec->extensions);
			}
		}

		return false;
	}
}