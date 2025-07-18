<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * BookmarksFixture
 */
class BookmarksFixture extends TestFixture
{
    /**
     * Init method
     *
     * @return void
     */
    public function init(): void
    {
        $this->records = [
            [
                'id' => 1,
                'title' => 'Lorem ipsum dolor sit amet',
                'url' => 'Lorem ipsum dolor sit amet',
                'user_id' => 1,
                'created' => '2025-07-18 00:12:57',
                'modified' => '2025-07-18 00:12:57',
            ],
        ];
        parent::init();
    }
}
