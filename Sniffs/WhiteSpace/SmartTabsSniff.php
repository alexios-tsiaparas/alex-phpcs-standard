<?php

namespace AlexiosTsiaparas\Sniffs\WhiteSpace;

use PHP_CodeSniffer\Sniffs\Sniff;
use PHP_CodeSniffer\Files\File;

/**
 * Enforces "smart tabs": tabs for indentation, spaces allowed only after the first non-whitespace.
 */
class SmartTabsSniff implements Sniff {
    public function register(): array {
        // We only need to inspect whitespace tokens
        return [T_WHITESPACE];
    }

    public function process(File $phpcsFile, $stackPtr): void {
        $tokens = $phpcsFile->getTokens();
        $token = $tokens[$stackPtr];

        // Only look at the first whitespace token of each line
        $prev = $phpcsFile->findPrevious(T_WHITESPACE, $stackPtr - 1, null, false, null, true);
        if ($prev !== false && $tokens[$prev]['line'] === $token['line']) {
            return; // Not the leading whitespace on this line
        }

        $content = $token['content'];

        // Skip empty or whitespace-only lines
        if (trim($content) === '') {
            return;
        }

        // Split leading whitespace into tabs then spaces
        $matches = [];
        if (preg_match('/^(\t*)( +)/', $content, $matches)) {
            $error = 'Tabs must be used for indentation; spaces are only allowed after the first non-whitespace (alignment).';
            $fix = $phpcsFile->addFixableError($error, $stackPtr, 'SpacesBeforeTabs');

            if ($fix) {
                $phpcsFile->fixer->beginChangeset();
                // Replace spaces before tabs with tabs
                $newContent = preg_replace('/^ +/', str_repeat("\t", strlen($matches[0]) / 4), $content);
                $phpcsFile->fixer->replaceToken($stackPtr, $newContent);
                $phpcsFile->fixer->endChangeset();
            }
            return;
        }

        // If indentation starts with spaces only (no tabs at all)
        if (preg_match('/^ +$/', $content)) {
            $error = 'Indentation must use tabs, not spaces.';
            $fix = $phpcsFile->addFixableError($error, $stackPtr, 'SpacesForIndent');

            if ($fix) {
                $phpcsFile->fixer->beginChangeset();
                $tabs = (int) floor(strlen($content) / 4);
                $phpcsFile->fixer->replaceToken($stackPtr, str_repeat("\t", $tabs));
                $phpcsFile->fixer->endChangeset();
            }
            return;
        }

        // If indentation is purely tabs, we’re good
        if (preg_match('/^\t+$/', $content)) {
            return;
        }

        // Allow tabs followed by spaces (alignment)
        if (preg_match('/^\t+ +$/', $content)) {
            return;
        }

        // Anything else (like mixed tabs/spaces in strange order)
        if (preg_match('/ +\t+/', $content)) {
            $error = 'Tabs must precede spaces in indentation.';
            $phpcsFile->addError($error, $stackPtr, 'TabsMustPrecedeSpaces');
        }
    }
}
