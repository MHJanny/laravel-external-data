<?php

namespace App\Contracts;

use Generator;

interface DataSourceInterface
{
    public function fetchUsers(): Generator;
    public function fetchPosts(): Generator;
}
