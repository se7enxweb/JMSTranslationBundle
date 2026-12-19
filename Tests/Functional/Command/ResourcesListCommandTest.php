<?php

declare(strict_types=1);

/*
 * Copyright 2011 Johannes M. Schmitt <schmittjoh@gmail.com>
 *
 * Licensed under the Apache License, Version 2.0 (the "License");
 * you may not use this file except in compliance with the License.
 * You may obtain a copy of the License at
 *
 * http://www.apache.org/licenses/LICENSE-2.0
 *
 * Unless required by applicable law or agreed to in writing, software
 * distributed under the License is distributed on an "AS IS" BASIS,
 * WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
 * See the License for the specific language governing permissions and
 * limitations under the License.
 */

namespace JMS\TranslationBundle\Tests\Functional\Command;

use Symfony\Component\Console\Input\ArgvInput;

final class ResourcesListCommandTest extends BaseCommandTestCase
{
    public function testList(): void
    {
        $input = new ArgvInput([
            'app/console',
            'jms:translation:list-resources',
        ]);

        $this->getApp()->run($input, $output = new Output());

        // Symfony 8 registers component bundles (validation, ...) by itself and their
        // translation directories are listed as well, so only the fixture entry is asserted.
        $content = $output->getContent();
        $this->assertStringStartsWith('Directories list :' . "\n", $content);
        $fixtureDir = '    - %kernel.project_dir%/Fixture/TestBundle/Resources/translations';
        $this->assertStringContainsString("\n" . $fixtureDir . "\n", $content);
        $this->assertStringEndsWith("\n" . 'done!' . "\n", $content);
    }

    public function testListFiles(): void
    {
        $input = new ArgvInput([
            'app/console',
            'jms:translation:list-resources',
            '--files',
        ]);

        $this->getApp()->run($input, $output = new Output());

        $content = $output->getContent();
        $this->assertStringStartsWith('Resources list :' . "\n", $content);
        $fixtureFile = '    - %kernel.project_dir%/Fixture/TestBundle/Resources/translations/messages.en.php';
        $this->assertStringContainsString("\n" . $fixtureFile . "\n", $content);
        $this->assertStringEndsWith("\n" . 'done!' . "\n", $content);
    }
}
