<?php

declare(strict_types=1);

/**
 * For psalm only. OCP\Template extends this private server class, which the
 * OCP package does not ship. Without it, psalm skips all code that uses a
 * Template. Signatures as in Nextcloud 33.
 */
class OC_Template {
	public function __construct(string $app, string $name, string $renderAs = '', bool $registerCall = true) {
	}

	public function assign(string $key, mixed $value): void {
	}

	public function fetchPage(?array $additionalParams = null): string {
		return '';
	}
}
