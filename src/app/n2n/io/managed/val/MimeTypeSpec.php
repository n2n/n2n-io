<?php

namespace n2n\io\managed\val;

use n2n\util\type\ArgUtils;

class MimeTypeSpec {

	function __construct(public readonly string $mimeType, public readonly array $extensions) {
		ArgUtils::valArray($this->extensions, 'string');
	}

	function __toString(): string {
		return $this->mimeType . ' ('
				. join(', ', array_map(fn (string $e) => '.' . $e, $this->extensions))  . ')';
	}

	/**
	 * @param array $arg
	 * @return MimeTypeSpec[]
	 */
	static function arrayFromMap(array $arg): array {
		$specs = [];
		foreach ($arg as $k => $v) {
			$specs[] = new MimeTypeSpec($k, $v);
		}
		return $specs;
	}
}