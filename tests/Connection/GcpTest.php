<?php
/*
 * Fusio
 * A web-application to create dynamically RESTful APIs
 *
 * Copyright (c) Christoph Kappestein <christoph.kappestein@gmail.com>
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU Affero General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * any later version.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU Affero General Public License for more details.
 *
 * You should have received a copy of the GNU Affero General Public License
 * along with this program.  If not, see <http://www.gnu.org/licenses/>.
 */

namespace Fusio\Adapter\Gcp\Tests\Connection;

use Fusio\Adapter\Gcp\Connection\Gcp;
use Fusio\Adapter\Gcp\Tests\GcpTestCase;
use Fusio\Engine\Parameters;
use Google\Cloud\Core\ServiceBuilder;

/**
 * GcpTest
 *
 * @author  Christoph Kappestein <christoph.kappestein@gmail.com>
 * @license http://www.apache.org/licenses/LICENSE-2.0
 * @link    https://www.fusio-project.org/
 */
class GcpTest extends GcpTestCase
{
    public function testGetConnection(): void
    {
        /** @var Gcp $connectionFactory */
        $connectionFactory = $this->getConnectionFactory()->factory(Gcp::class);

        $config = new Parameters([
            'projectId' => 'foo',
        ]);

        $connection = $connectionFactory->getConnection($config);

        $this->assertInstanceOf(ServiceBuilder::class, $connection);
    }
}
