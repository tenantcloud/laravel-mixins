<?php

namespace Tests\Database\Models;

use Illuminate\Database\Eloquent\SoftDeletes;

class SoftDeletableTestStub extends TestStub
{
	use SoftDeletes;
}
