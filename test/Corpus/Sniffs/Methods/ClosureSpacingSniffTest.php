<?php

namespace Corpus\Sniffs\Methods;

use Corpus\Sniffs\TestCase;

class ClosureSpacingSniffTest extends TestCase {

	public function testErrors() : void {
		$report = self::checkFile(__DIR__ . '/ClosureSpacingSniff.data/example.php');
		$this->assertSame(7, $report->getErrorCount());

		self::assertAllFixedInFile($report);
	}

}
