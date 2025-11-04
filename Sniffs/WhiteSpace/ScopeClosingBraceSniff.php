<?php

namespace AlexiosTsiaparas\Sniffs\WhiteSpace;

use PHP_CodeSniffer\Files\File;
use PHP_CodeSniffer\Sniffs\Sniff;

class ScopeClosingBraceSniff implements Sniff {
    public function register(): array { return [T_CLOSE_CURLY_BRACKET]; }

    public function process(File $phpcsFile, $stackPtr): void {
        $tokens = $phpcsFile->getTokens();
        $openPtr = $tokens[$stackPtr]['bracket_opener'] ?? null;
        if($openPtr === null) return;

        // If the entire scope is on one line, allow it.
        if($tokens[$openPtr]['line'] === $tokens[$stackPtr]['line']) return;

        // Otherwise, brace must be on its own line.
        $prevPtr = $phpcsFile->findPrevious(T_WHITESPACE, $stackPtr - 1, null, true);
        if($tokens[$prevPtr]['line'] === $tokens[$stackPtr]['line']) {
            $error = 'Closing brace must be on a line by itself.';
            $fix = $phpcsFile->addFixableError($error, $stackPtr, 'ContentBefore');
            if($fix) {
                $phpcsFile->fixer->beginChangeset();
                $phpcsFile->fixer->addNewlineBefore($stackPtr);
                $phpcsFile->fixer->endChangeset();
            }
        }
    }
}
