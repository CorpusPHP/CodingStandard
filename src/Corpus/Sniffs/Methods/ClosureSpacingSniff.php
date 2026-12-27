<?php

namespace Corpus\Sniffs\Methods;

use PHP_CodeSniffer\Files\File;
use PHP_CodeSniffer\Sniffs\Sniff;

/**
 * Sniff: `Corpus.Methods.ClosureSpacing`
 *
 * Force whitespace between function/fn keyword and opening paren on closures, except when the parameters
 * start on their own line, in which case there must be none.
 *
 * **Example:**
 *
 * ```php
 * $foo = function( string $foo ) { echo $foo; };
 * $bar = fn( int $bar ) => $bar + 1;
 * $baz = function (
 *     string $foo,
 *     int $bar
 * ) { echo $foo . $bar; };
 * ```
 *
 * Becomes:
 *
 * ```php
 * $foo = function ( string $foo ) { echo $foo; };
 * $bar = fn ( int $bar ) => $bar + 1;
 * $baz = function(
 *     string $foo,
 *     int $bar
 * ) { echo $foo . $bar; };
 * ```
 */
class ClosureSpacingSniff implements Sniff {

	public const CODE_BAD_CLOSURE_LEADING_WHITESPACE = 'BadClosureLeadingWhitespace';

	public function register() : array {
		return [
			T_FN,
			T_CLOSURE,
		];
	}

	public function process( File $phpcsFile, $stackPtr ) : void {
		$tokens  = $phpcsFile->getTokens();
		$nextPtr = $stackPtr + 1;

		if( isset($tokens[$nextPtr]['code']) ) {

			if( $this->hasMultilineParameters($phpcsFile, $stackPtr) ) {
				if( $tokens[$nextPtr]['code'] === T_WHITESPACE ) {
					$fix = $phpcsFile->addFixableError('Unexpected whitespace following closure keyword with multiline parameters.', $nextPtr, self::CODE_BAD_CLOSURE_LEADING_WHITESPACE);
					if( $fix === true ) {
						$phpcsFile->fixer->beginChangeset();
						$phpcsFile->fixer->replaceToken($nextPtr, '');
						$phpcsFile->fixer->endChangeset();
					}
				}

				return;
			}

			if( $tokens[$nextPtr]['code'] !== T_WHITESPACE ) {
				$fix = $phpcsFile->addFixableError('Missing whitespace following closure keyword.', $nextPtr, self::CODE_BAD_CLOSURE_LEADING_WHITESPACE);
				if( $fix === true ) {
					$phpcsFile->fixer->beginChangeset();
					$phpcsFile->fixer->addContentBefore($nextPtr, ' ');
					$phpcsFile->fixer->endChangeset();
				}

				return;
			}

			if($tokens[$nextPtr]['content'] !== ' ') {
				$fix = $phpcsFile->addFixableError('Incorrect whitespace following closure keyword.', $nextPtr, self::CODE_BAD_CLOSURE_LEADING_WHITESPACE);
				if( $fix === true ) {
					$phpcsFile->fixer->beginChangeset();
					$phpcsFile->fixer->replaceToken($nextPtr, ' ');
					$phpcsFile->fixer->endChangeset();
				}
			}
		}
	}

	private function hasMultilineParameters( File $phpcsFile, int $stackPtr ) : bool {
		$tokens = $phpcsFile->getTokens();

		$openPtr = $phpcsFile->findNext(T_WHITESPACE, $stackPtr + 1, null, true);
		if( $openPtr === false || $tokens[$openPtr]['code'] !== T_OPEN_PARENTHESIS ) {
			return false;
		}

		$firstPtr = $phpcsFile->findNext(T_WHITESPACE, $openPtr + 1, null, true);

		return $firstPtr !== false && $tokens[$firstPtr]['line'] > $tokens[$openPtr]['line'];
	}

}
