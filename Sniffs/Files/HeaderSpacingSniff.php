<?php

namespace AlexiosTsiaparas\Sniffs\Files;

use PHP_CodeSniffer\Sniffs\Sniff;
use PHP_CodeSniffer\Files\File;

class HeaderSpacingSniff implements Sniff {
    public function register(): array {
        // Run once at the top of each PHP file
        return [T_OPEN_TAG];
    }

    public function process(File $phpcsFile, $stackPtr): void {
        $tokens = $phpcsFile->getTokens();
        $totalTokens = \count($tokens);

        // Find the declare(strict_types=1) statement
        $declarePtr = $phpcsFile->findNext(T_DECLARE, $stackPtr + 1);
        if ($declarePtr === false) return;

        // Find the next non-empty token after declare
        $nextPtr = $phpcsFile->findNext([T_WHITESPACE, T_SEMICOLON], $declarePtr + 1, $totalTokens, true);
        if ($nextPtr === false) return;

        $declareLine = $tokens[$declarePtr]['line'];
        $nextLine = $tokens[$nextPtr]['line'];

        // Case 1: Docblock follows declare — must be directly after (no blank line)
        if ($tokens[$nextPtr]['code'] === T_DOC_COMMENT_OPEN_TAG) {
            if ($nextLine !== $declareLine + 1) {
                $error = 'File docblock must immediately follow declare(strict_types=1); with no blank line.';
                $fix = $phpcsFile->addFixableError($error, $nextPtr, 'ExtraLineAfterDeclare');

                if ($fix) {
                    $phpcsFile->fixer->beginChangeset();
                    for ($i = $declarePtr + 1; $i < $nextPtr; $i++) {
                        if ($tokens[$i]['line'] > $declareLine && $tokens[$i]['line'] < $nextLine) {
                            $phpcsFile->fixer->replaceToken($i, '');
                        }
                    }
                    $phpcsFile->fixer->endChangeset();
                }
            }
        }

        // Case 2: Everything else (docblock → namespace, namespace → use, etc.) must have one blank line
        $headerTokens = [T_NAMESPACE, T_USE];
        foreach ($headerTokens as $headerToken) {
            $ptr = $phpcsFile->findNext($headerToken, $stackPtr + 1);
            if ($ptr !== false) {
                $prevPtr = $phpcsFile->findPrevious([T_WHITESPACE], $ptr - 1, null, true);
                $expectedLine = $tokens[$prevPtr]['line'] + 2; // 1 blank line
                $actualLine = $tokens[$ptr]['line'];

                if ($actualLine !== $expectedLine) {
                    $error = sprintf(
                        'There must be exactly one blank line before %s statement.',
                        strtolower($tokens[$ptr]['content'])
                    );
                    $fix = $phpcsFile->addFixableError($error, $ptr, 'IncorrectSpacingBeforeHeaderBlock');

                    if ($fix) {
                        $phpcsFile->fixer->beginChangeset();
                        $phpcsFile->fixer->replaceToken($ptr - 1, "\n\n");
                        $phpcsFile->fixer->endChangeset();
                    }
                }
            }
        }
    }
}
