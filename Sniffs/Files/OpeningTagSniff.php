<?php declare(strict_types=1);
/**
 * @author Alexios Tsiaparas <alexios@tsiaparas.com>
 * @copyright 2025 Alexios Tsiaparas
 * @license https://opensource.org/license/mit MIT
 */

namespace AlexiosTsiaparas\Sniffs\Files;

use PHP_CodeSniffer\Sniffs\Sniff;
use PHP_CodeSniffer\Files\File;

class OpeningTagSniff implements Sniff {
    /**
     * Listen to the first open tag.
     */
    public function register(): array {
        return [T_OPEN_TAG];
    }

    /**
     * Process the open tag token.
     */
    public function process(File $phpcsFile, $stackPtr): void {
        $tokens = $phpcsFile->getTokens();
        $nextToken = $tokens[$stackPtr + 1] ?? null;

        // Get the line content after "<?php"
        $lineContent = '';
        for ($i = $stackPtr + 1; $i < count($tokens); $i++) {
            if ($tokens[$i]['line'] !== $tokens[$stackPtr]['line']) break;
            $lineContent .= $tokens[$i]['content'];
        }

        $expected = 'declare(strict_types=1);';

        // Trim spaces and check if the declaration is on the same line
        if (strpos(trim($lineContent), $expected) !== 0) {
            $error = 'Opening tag must be followed by "declare(strict_types=1);" on the same line.';
            $phpcsFile->addError($error, $stackPtr, 'MissingInlineStrictTypes');
        }
    }
}
