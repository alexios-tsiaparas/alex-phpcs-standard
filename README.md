I will create my PHPCS standard because I disagree with some PSR-12 rules. The rules that I change are:

* The first line in all PHP files must be:
  
  ```php
  <?php declare(strict_types=1);
  ```

* The file-level docblock must be on the next line of the opening line, without any blank lines. All other header blocks must be separated by a single blank line:
  
  ```php
  <?php declare(strict_types=1);
  /**
   * @author Alexios Tsiaparas <alexios@tsiaparas.com>
   * @copyright 2025 Alexios Tsiaparas
   * @license https://opensource.org/license/mit MIT
   */
  ```

* Opening brace of a class must be on the same line after the definition:
  
  ```php
  <?php declare(strict_types=1);
  /**
   * @author Alexios Tsiaparas <alexios@tsiaparas.com>
   * @copyright 2025 Alexios Tsiaparas
   * @license https://opensource.org/license/mit MIT
   */
  class Test {

  }
  ```

* Tabs must be used to indent lines; spaces are not allowed
* Opening brace of a function must be on the same line. If it is a one-liner, then the whole function can be on a single line.
* Opening parenthesis of control and looping structures must not have spaces before or after them.
* Control and looping structures can be in one line if one-liners