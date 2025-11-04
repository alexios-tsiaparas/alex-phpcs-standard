<?php

namespace AlexiosTsiaparas\Sniffs\Functions;

use PHP_CodeSniffer\Files\File;
use PHP_CodeSniffer\Standards\Squiz\Sniffs\Functions\MultiLineFunctionDeclarationSniff;

class SingleLineFunctionDeclarationSniff extends MultiLineFunctionDeclarationSniff {
    public function process(File $phpcsFile, $stackPtr) {
        $tokens = $phpcsFile->getTokens();

        // Find the function's opening and closing braces
        $openingBrace = $phpcsFile->findNext(T_OPEN_CURLY_BRACKET, $stackPtr);
        if ($openingBrace === false) return;

        $closingBrace = $tokens[$openingBrace]['bracket_closer'] ?? null;
        if (!$closingBrace) return;

        $openLine = $tokens[$openingBrace]['line'];
        $closeLine = $tokens[$closingBrace]['line'];

        // If the function opens and closes on the same line, allow it
        if($openLine === $closeLine) return;

        $nextNonEmpty = $phpcsFile->findNext(
            [T_WHITESPACE, T_COMMENT], 
            $openingBrace + 1, 
            $closingBrace, 
            true
        );
        if($nextNonEmpty !== false && $tokens[$nextNonEmpty]['line'] === $openLine) {
            $error = 'Opening brace must be the last content on the line for multi-line functions.';
            $fix = $phpcsFile->addFixableError($error, $openingBrace, 'BraceNotLastOnLine');
            if($fix) {
                $phpcsFile->fixer->beginChangeset();

                // Move the code after the brace onto the next line
                $contentAfterBrace = '';
                for($i = $openingBrace + 1; $i < $nextNonEmpty; $i++) {
                    $contentAfterBrace .= $tokens[$i]['content'];
                    $phpcsFile->fixer->replaceToken($i, '');
                }

                $phpcsFile->fixer->addNewline($openingBrace);
                $phpcsFile->fixer->endChangeset();
            }
        }
    }
}
