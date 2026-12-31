<?php
declare(strict_types=1);
require_once __DIR__.'/../includes/search.php';
assert_options(ASSERT_ACTIVE,1);assert_options(ASSERT_EXCEPTION,1);
assert(e('<script>')==='&lt;script&gt;');assert(escapeLike('a%_!')==='a!%!_!!');
assert(length('é')===1);assert(validCriteria(criteria()));
