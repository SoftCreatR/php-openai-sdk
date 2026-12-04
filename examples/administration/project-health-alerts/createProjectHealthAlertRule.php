<?php

/*
 * Copyright (c) 2023-present, Sascha Greuel and Contributors
 *
 * Permission to use, copy, modify, and/or distribute this software for any
 * purpose with or without fee is hereby granted, provided that the above
 * copyright notice and this permission notice appear in all copies.
 *
 * THE SOFTWARE IS PROVIDED "AS IS" AND THE AUTHOR DISCLAIMS ALL WARRANTIES
 * WITH REGARD TO THIS SOFTWARE INCLUDING ALL IMPLIED WARRANTIES OF
 * MERCHANTABILITY AND FITNESS. IN NO EVENT SHALL THE AUTHOR BE LIABLE FOR
 * ANY SPECIAL, DIRECT, INDIRECT, OR CONSEQUENTIAL DAMAGES OR ANY DAMAGES
 * WHATSOEVER RESULTING FROM LOSS OF USE, DATA OR PROFITS, WHETHER IN AN
 * ACTION OF CONTRACT, NEGLIGENCE OR OTHER TORTIOUS ACTION, ARISING OUT OF
 * OR IN CONNECTION WITH THE USE OR PERFORMANCE OF THIS SOFTWARE.
 */

require_once __DIR__ . '/../../OpenAIFactory.php';

// Create the rule disabled so it does not send notifications.
// POST /organization/projects/{project_id}/health/alert_rules
OpenAIFactory::adminRequest(
    'createProjectHealthAlertRule',
    [
        'project_id' => 'proj_abc123',
    ],
    [
        'name' => 'SDK example API error rate',
        'enabled' => false,
        'condition' => [
            'type' => 'error_rate',
            'threshold' => 0.05,
            'window_seconds' => 300,
        ],
        'notifications' => [
            'email' => [
                'enabled' => true,
                'project_owners' => true,
            ],
        ],
    ],
);
