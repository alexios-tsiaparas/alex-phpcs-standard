<?php

namespace AlexiosTsiaparas\Sniffs\Classes;

use PHP_CodeSniffer\Sniffs\Sniff;
use PHP_CodeSniffer\Files\File;

/**
 * Ensures that classes, interfaces, traits, functions, and methods
 * open their brace on the same line, separated by one space.
 */
class InlineBraceSniff implements Sniff {
    public function register(): array {
        return [T_CLASS, T_INTERFACE, T_TRAIT, T_FUNCTION];
    }

    public function process(File $phpcsFile, $stackPtr): void {
        $tokens = $phpcsFile->getTokens();

        $declaration = $tokens[$stackPtr]['content'];
        $openingBrace = $phpcsFile->findNext(T_OPEN_CURLY_BRACKET, $stackPtr);
        if ($openingBrace === false) {
            return;
        }

        $declLine = $tokens[$stackPtr]['line'];
        $braceLine = $tokens[$openingBrace]['line'];

        // --- Check 1: brace must be on same line ---
        if ($braceLine !== $declLine) {
            $fix = $phpcsFile->addFixableError(
                sprintf('Opening brace of %s must be on the same line, separated by one space.', strtolower($declaration)),
                $openingBrace,
                'BraceOnNewLine'
            );

            if ($fix) {
                $phpcsFile->fixer->beginChangeset();

                // Remove whitespace/newlines before brace
                for ($i = $openingBrace - 1; $i > $stackPtr; $i--) {
                    if ($tokens[$i]['code'] === T_WHITESPACE) {
                        $phpcsFile->fixer->replaceToken($i, '');
                    } else {
                        break;
                    }
                }

                // Ensure one space before brace
                $phpcsFile->fixer->addContent($stackPtr, ' {');
                $phpcsFile->fixer->replaceToken($openingBrace, '');

                $phpcsFile->fixer->endChangeset();
            }

            return;
        }

        // --- Check 2: ensure exactly one space before brace ---
        $prev = $openingBrace - 1;
        $content = $tokens[$prev]['content'] ?? '';

        if ($tokens[$prev]['code'] !== T_WHITESPACE || $content !== ' ') {
            $fix = $phpcsFile->addFixableError(
                sprintf('There must be exactly one space between %s declaration and the opening brace.', strtolower($declaration)),
                $openingBrace,
                'IncorrectSpaceBeforeBrace'
            );

            if ($fix) {
                $phpcsFile->fixer->beginChangeset();
                $phpcsFile->fixer->replaceToken($prev, ' ');
                $phpcsFile->fixer->endChangeset();
            }
        }
    }
}
