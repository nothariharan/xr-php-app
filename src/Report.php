<?php
namespace XrPhp\App;

use XrPhp\StrKit\BaseFormatter;
use XrPhp\StrKit\StrKit;

class Report extends BaseFormatter
{
    private StrKit $kit;
    private Helper $helper;

    public function __construct() { $this->kit = new StrKit(' '); $this->helper = new Helper(); }
    public function runStatic(string $s): string { return StrKit::kitTrim($s); }
    public function runNew(): StrKit { return new StrKit('.'); }
    public function runInstance(string $s): string { return $this->kit->kitPad($s, 8); }
    public function runInherited(string $s): string { return $this->kitWrap($s); }
    public function localCall(string $s): string { return $this->helper->helpOne($s); }
    public function localPlain(string $s): string { return $this->localCall($s); }
}
