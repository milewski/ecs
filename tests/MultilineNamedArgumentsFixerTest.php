<?php

declare(strict_types = 1);

namespace Milewski\ECS\Tests;

use Milewski\ECS\Tests\Support\EcsTestCase;

final class MultilineNamedArgumentsFixerTest extends EcsTestCase
{
    public function test_container_repository_calls_in_global_functions_use_all_declared_names(): void
    {
        $header = <<<'PHP'
        <?php

        declare(strict_types = 1);

        use function Milewski\ECS\Tests\Support\complex_return_app as app;

        use Milewski\ECS\Tests\Support\ReflectionAnnouncementRepository as AnnouncementRepository;

        function mark_done_team_update(OAuthUser $author, AnnouncementKind $kind): Announcement
        {

        PHP;

        $input = $header . <<<'PHP'
            return app(AnnouncementRepository::class)->create(
                $author,
                'CRM Managers',
                $kind,
                'New refund rules',
                'Refunds now need a manager.',
                [],
                [],
                null,
                null,
            );
        }

        PHP;

        $expected = $header . <<<'PHP'
            return app(AnnouncementRepository::class)->create(
                author: $author,
                audience: 'CRM Managers',
                kind: $kind,
                title: 'New refund rules',
                body: 'Refunds now need a manager.',
                userIds: [],
                teamIds: [],
                startsAt: null,
                endsAt: null,
            );
        }

        PHP;

        $this->assertCodeIsFixedTo($input, $expected);
        $this->assertCodeIsFixedTo($expected, $expected);
    }

    public function test_supplier_trait_calls_receive_named_arguments_in_the_default_preset(): void
    {
        $input = <<<'PHP'
        <?php

        declare(strict_types = 1);

        use Milewski\ECS\Tests\Support\ReflectionSupplierTools as CallsSupplierPricingTools;

        final class SupplierToolsTest
        {
            use CallsSupplierPricingTools;

            public function archive(array $supplier): void
            {
                $contact = $this->supplierToolResult(
                    UpsertSupplierContactTool::class,
                    [ 'supplier_slug' => $supplier[ 'slug' ], 'name' => 'Test Contact A', 'is_primary' => true ],
                );

                $archivedContact = $this->supplierToolResult(
                    ArchiveSupplierContactTool::class,
                    [ 'supplier_slug' => $supplier[ 'slug' ], 'id' => $contact[ 'id' ], 'reason' => 'Test contact archived.' ],
                );

                $archivedSupplier = $this->supplierToolResult(
                    ArchiveSupplierTool::class,
                    [ 'slug' => $supplier[ 'slug' ], 'reason' => 'Test supplier archived.' ],
                );
            }
        }

        PHP;

        $expected = str_replace(
            [ 'UpsertSupplierContactTool::class,', 'ArchiveSupplierContactTool::class,', 'ArchiveSupplierTool::class,', "            [ '" ],
            [ 'tool: UpsertSupplierContactTool::class,', 'tool: ArchiveSupplierContactTool::class,', 'tool: ArchiveSupplierTool::class,', "            arguments: [ '" ],
            $input,
        );

        $this->assertCodeIsFixedTo($input, $expected, 'SupplierToolsTest.php');
        $this->assertCodeIsFixedTo($expected, $expected, 'SupplierToolsTest.php');
    }

    public function test_inherited_mcp_mixin_arguments_are_named_in_the_default_preset(): void
    {
        $input = <<<'PHP'
        <?php

        declare(strict_types = 1);

        use Milewski\ECS\Tests\Support\ReflectionMcpServer as MetaAdsServer;

        test('a mismatched mutation target identity cannot authorize a write', function (): void {

            meta_management_fake([ 'GET /201' => [ 'id' => '202', 'account_id' => '123' ] ]);

            MetaAdsServer::tool(
                app(MetaAdsEndpointCatalog::class)->tool('meta-ads-campaigns-write'),
                [ 'operation' => 'campaigns-update', 'params' => [ 'account_id' => '123', 'campaign_id' => '201' ], 'body' => [ 'name' => 'Synthetic update' ], 'confirm' => true ],
            )
                ->assertHasErrors()
                ->assertSee('mutation target');

            Http::assertNotSent(static fn (Request $request): bool => $request->method() === 'POST');

        });

        PHP;

        $expected = str_replace(
            [ "        app(", "        [ 'operation'" ],
            [ "        tool: app(", "        arguments: [ 'operation'" ],
            $input,
        );

        $this->assertCodeIsFixedTo($input, $expected);
        $this->assertCodeIsFixedTo($expected, $expected);
    }

    public function test_pest_test_headers_are_inline_and_positional_in_the_default_preset(): void
    {
        $input = <<<'PHP'
        <?php

        declare(strict_types = 1);

        test(
            description: 'a patient a media buyer brought in who buys through a remarketing link is charged by both',
            closure: function () use ($run, $visitor, $sale, $fee, $organic): void {

                $fee($this->buyer, 'source', 'organic', '10.00');
                $origin = $visitor($organic);
                $returning = $visitor([ 'origin_visitor_id' => $origin, 'recovery_entry' => 'order_link', 'created_at' => '2026-09-12 11:00:00' ]);
                $sale($returning, 'in_returned', 'subscription_create', [ 'recovery_campaign_key' => 'rapid_response_order_link_v1' ]);

                $this->assertEquals(40.00, $run('kpis', 'cash')[ 0 ][ 'agency_fees' ]);

            },
        );

        PHP;

        $expected = <<<'PHP'
        <?php

        declare(strict_types = 1);

        test('a patient a media buyer brought in who buys through a remarketing link is charged by both', function () use ($run, $visitor, $sale, $fee, $organic): void {

            $fee($this->buyer, 'source', 'organic', '10.00');

            $origin = $visitor($organic);
            $returning = $visitor([ 'origin_visitor_id' => $origin, 'recovery_entry' => 'order_link', 'created_at' => '2026-09-12 11:00:00' ]);

            $sale($returning, 'in_returned', 'subscription_create', [ 'recovery_campaign_key' => 'rapid_response_order_link_v1' ]);

            $this->assertEquals(40.00, $run('kpis', 'cash')[ 0 ][ 'agency_fees' ]);

        });

        PHP;

        $this->assertCodeIsFixedTo($input, $expected);
        $this->assertCodeIsFixedTo($expected, $expected);
    }

    public function test_newly_expanded_calls_receive_control_block_padding_in_one_pass(): void
    {
        $input = <<<'PHP'
        <?php

        declare(strict_types = 1);

        final class ConditionalCalls
        {
            public function send(bool $ready, object $ticket, object $customer): void
            {
                if ($ready) {
                    unknown_function($ticket->recipientDisplayNameForTheTicketNotification, $customer->recipientDisplayNameForTheTicketNotification);
                }
            }
        }

        PHP;

        $expected = <<<'PHP'
        <?php

        declare(strict_types = 1);

        final class ConditionalCalls
        {
            public function send(bool $ready, object $ticket, object $customer): void
            {
                if ($ready) {

                    unknown_function(
                        $ticket->recipientDisplayNameForTheTicketNotification,
                        $customer->recipientDisplayNameForTheTicketNotification,
                    );

                }
            }
        }

        PHP;

        $this->assertCodeIsFixedTo($input, $expected, 'ConditionalCalls.php');
        $this->assertCodeIsFixedTo($expected, $expected, 'ConditionalCalls.php');
    }

    public function test_long_constructor_calls_are_expanded_and_named(): void
    {
        $fixtureDirectory = __DIR__ . '/Fixtures/MultilineNamedArgumentsFixer';

        $this->assertFixtureIsFixedTo(
            inputFixture: $fixtureDirectory . '/Before/LongCalls.php',
            expectedFixture: $fixtureDirectory . '/After/LongCalls.php',
        );
    }

    public function test_expanded_long_calls_are_idempotent(): void
    {
        $this->assertFixturePasses(
            fixture: __DIR__ . '/Fixtures/MultilineNamedArgumentsFixer/After/LongCalls.php',
        );
    }

    public function test_multiline_calls_use_resolved_parameter_names(): void
    {
        $fixtureDirectory = __DIR__ . '/Fixtures/MultilineNamedArgumentsFixer';

        $this->assertFixtureIsFixedTo(
            inputFixture: $fixtureDirectory . '/Before/MultilineCalls.php',
            expectedFixture: $fixtureDirectory . '/After/MultilineCalls.php',
        );
    }

    public function test_methods_called_on_new_objects_use_resolved_parameter_names(): void
    {
        $fixtureDirectory = __DIR__ . '/Fixtures/MultilineNamedArgumentsFixer';

        $this->assertFixtureIsFixedTo(
            inputFixture: $fixtureDirectory . '/Before/PestValidation.php',
            expectedFixture: $fixtureDirectory . '/After/PestValidation.php',
        );
    }

    public function test_fluent_method_chains_use_resolved_parameter_names(): void
    {
        $fixtureDirectory = __DIR__ . '/Fixtures/MultilineNamedArgumentsFixer';

        $this->assertFixtureIsFixedTo(
            inputFixture: $fixtureDirectory . '/Before/FluentQuery.php',
            expectedFixture: $fixtureDirectory . '/After/FluentQuery.php',
        );
    }

    public function test_typed_property_receivers_use_resolved_parameter_names(): void
    {
        $fixtureDirectory = __DIR__ . '/Fixtures/MultilineNamedArgumentsFixer';

        $this->assertFixtureIsFixedTo(
            inputFixture: $fixtureDirectory . '/Before/TypedPropertyCalls.php',
            expectedFixture: $fixtureDirectory . '/After/TypedPropertyCalls.php',
        );
    }

    public function test_typed_parameter_receivers_use_resolved_parameter_names(): void
    {
        $fixtureDirectory = __DIR__ . '/Fixtures/MultilineNamedArgumentsFixer';

        $this->assertFixtureIsFixedTo(
            inputFixture: $fixtureDirectory . '/Before/ParameterReceiverCalls.php',
            expectedFixture: $fixtureDirectory . '/After/ParameterReceiverCalls.php',
        );
    }

    public function test_locally_assigned_object_receivers_use_resolved_parameter_names(): void
    {
        $fixtureDirectory = __DIR__ . '/Fixtures/MultilineNamedArgumentsFixer';

        $this->assertFixtureIsFixedTo(
            inputFixture: $fixtureDirectory . '/Before/LocalVariableCalls.php',
            expectedFixture: $fixtureDirectory . '/After/LocalVariableCalls.php',
        );
    }

    public function test_local_type_inference_covers_aliases_factories_clones_and_invokable_objects(): void
    {
        $fixtureDirectory = __DIR__ . '/Fixtures/MultilineNamedArgumentsFixer';

        $this->assertFixtureIsFixedTo(
            inputFixture: $fixtureDirectory . '/Before/InferredReceiverMatrix.php',
            expectedFixture: $fixtureDirectory . '/After/InferredReceiverMatrix.php',
        );
    }

    public function test_namespace_alias_and_source_inheritance_are_resolved(): void
    {
        $fixtureDirectory = __DIR__ . '/Fixtures/MultilineNamedArgumentsFixer';

        $this->assertFixtureIsFixedTo(
            inputFixture: $fixtureDirectory . '/Before/NamespaceResolution.php',
            expectedFixture: $fixtureDirectory . '/After/NamespaceResolution.php',
        );
    }

    public function test_class_string_function_receivers_use_resolved_parameter_names(): void
    {
        $fixtureDirectory = __DIR__ . '/Fixtures/MultilineNamedArgumentsFixer';

        $this->assertFixtureIsFixedTo(
            inputFixture: $fixtureDirectory . '/Before/ClassStringFunctionCalls.php',
            expectedFixture: $fixtureDirectory . '/After/ClassStringFunctionCalls.php',
        );
    }

    public function test_pest_bound_this_uses_configured_test_case_and_trait_parameter_names(): void
    {
        $fixtureDirectory = __DIR__ . '/Fixtures/MultilineNamedArgumentsFixer';

        $this->assertFixtureIsFixedTo(
            inputFixture: $fixtureDirectory . '/Before/PestBoundThisCalls.php',
            expectedFixture: $fixtureDirectory . '/After/PestBoundThisCalls.php',
        );
    }

    public function test_pest_bound_this_output_is_idempotent(): void
    {
        $this->assertFixturePasses(
            fixture: __DIR__ . '/Fixtures/MultilineNamedArgumentsFixer/After/PestBoundThisCalls.php',
        );
    }

    public function test_multiline_assertions_on_a_pest_api_response_receive_argument_names(): void
    {
        $input = <<<'PHP'
        <?php

        declare(strict_types = 1);

        use Milewski\ECS\Tests\Support\ReflectionPestApi;
        use Milewski\ECS\Tests\Support\ReflectionPestAssertions;
        use Milewski\ECS\Tests\Support\ReflectionPestTestCase;

        uses(ReflectionPestTestCase::class, ReflectionPestAssertions::class, ReflectionPestApi::class);

        test('recording links follow call access', function (array $change): void {

            $this
                ->api(ApiEndpoint::Calls, [ 'call_id' => $this->answered->id ])
                ->assertOk()
                ->assertJsonPath(
                    'data.rows.0.recording_url',
                    sprintf('https://crm.example.test/?section=calls&call=%s', $this->answered->id),
                );

            $this->changeAccess($change);

            $this
                ->api(ApiEndpoint::Calls, [ 'call_id' => $this->answered->id ])
                ->assertOk()
                ->assertJsonPath('data.rows.0.call_id', $this->answered->id)
                ->assertJsonPath('data.rows.0.recording_url', null);

        })->with([
            'waiting call' => [ [ 'status' => 'waiting' ] ],
        ]);

        PHP;

        $expected = str_replace(
            [ "            'data.rows.0.recording_url',", '            sprintf(' ],
            [ "            path: 'data.rows.0.recording_url',", '            expect: sprintf(' ],
            $input,
        );

        $this->assertCodeIsFixedTo($input, $expected);
        $this->assertCodeIsFixedTo($expected, $expected);
    }

    public function test_magic_methods_functions_traits_top_level_calls_and_complex_arguments_are_resolved(): void
    {
        $fixtureDirectory = __DIR__ . '/Fixtures/MultilineNamedArgumentsFixer';

        $this->assertFixtureIsFixedTo(
            inputFixture: $fixtureDirectory . '/Before/ReceiverContextMatrix.php',
            expectedFixture: $fixtureDirectory . '/After/ReceiverContextMatrix.php',
        );
    }

    public function test_captured_receivers_are_resolved_through_nested_test_and_arrow_function_scopes(): void
    {
        $fixtureDirectory = __DIR__ . '/Fixtures/MultilineNamedArgumentsFixer';

        $this->assertFixtureIsFixedTo(
            inputFixture: $fixtureDirectory . '/Before/CapturedClosureCalls.php',
            expectedFixture: $fixtureDirectory . '/After/CapturedClosureCalls.php',
        );
    }

    public function test_nested_multiline_calls_to_captured_closures_use_their_declared_names(): void
    {
        $input = <<<'PHP'
        <?php

        declare(strict_types = 1);

        $makeEvent = static fn (string $eventType, array $object): array => [
            'type' => $eventType,
            'data' => [ 'object' => $object ],
        ];

        test('an invoice event is normalized', function () use ($makeEvent): void {

            $event = $this->processor->process('billing', $makeEvent(
                'invoice.paid',
                [
                    'id' => 'invoice_123',
                    'items' => [ [ 'amount' => 1000 ] ],
                ],
            ));

            $this->assertSame('invoice.paid', $event[ 'type' ]);

        });

        PHP;

        $expected = str_replace(
            [ "        'invoice.paid',", "        [\n            'id'" ],
            [ "        eventType: 'invoice.paid',", "        object: [\n            'id'" ],
            $input,
        );

        $this->assertCodeIsFixedTo($input, $expected);
        $this->assertCodeIsFixedTo($expected, $expected);
    }

    public function test_typed_arrow_parameters_resolve_nested_method_arguments(): void
    {
        $fixtureDirectory = __DIR__ . '/Fixtures/MultilineNamedArgumentsFixer';

        $this->assertFixtureIsFixedTo(
            inputFixture: $fixtureDirectory . '/Before/NestedArrowRuleCalls.php',
            expectedFixture: $fixtureDirectory . '/After/NestedArrowRuleCalls.php',
        );
    }

    public function test_fluent_when_callbacks_use_resolved_parameter_names(): void
    {
        $fixtureDirectory = __DIR__ . '/Fixtures/MultilineNamedArgumentsFixer';

        $this->assertFixtureIsFixedTo(
            inputFixture: $fixtureDirectory . '/Before/ConditionalQueryCalls.php',
            expectedFixture: $fixtureDirectory . '/After/ConditionalQueryCalls.php',
        );
    }

    public function test_nested_callback_outputs_are_idempotent(): void
    {
        $fixtureDirectory = __DIR__ . '/Fixtures/MultilineNamedArgumentsFixer/After';

        $this->assertFixturePasses($fixtureDirectory . '/NestedArrowRuleCalls.php');
        $this->assertFixturePasses($fixtureDirectory . '/ConditionalQueryCalls.php');
    }

    public function test_comprehensive_receiver_context_output_is_idempotent(): void
    {
        $this->assertFixturePasses(
            fixture: __DIR__ . '/Fixtures/MultilineNamedArgumentsFixer/After/ReceiverContextMatrix.php',
        );
    }

    public function test_captured_receiver_output_is_idempotent(): void
    {
        $this->assertFixturePasses(
            fixture: __DIR__ . '/Fixtures/MultilineNamedArgumentsFixer/After/CapturedClosureCalls.php',
        );
    }

    public function test_class_string_function_output_is_idempotent(): void
    {
        $this->assertFixturePasses(
            fixture: __DIR__ . '/Fixtures/MultilineNamedArgumentsFixer/After/ClassStringFunctionCalls.php',
        );
    }

    public function test_already_named_multiline_calls_are_idempotent(): void
    {
        $this->assertFixturePasses(
            fixture: __DIR__ . '/Fixtures/MultilineNamedArgumentsFixer/After/MultilineCalls.php',
        );
    }

    public function test_inferred_receiver_output_is_idempotent(): void
    {
        $this->assertFixturePasses(
            fixture: __DIR__ . '/Fixtures/MultilineNamedArgumentsFixer/After/InferredReceiverMatrix.php',
        );
    }

    public function test_inline_first_and_single_argument_calls_are_left_unchanged(): void
    {
        $this->assertFixturePasses(
            fixture: __DIR__ . '/Fixtures/MultilineNamedArgumentsFixer/Valid/PartiallyMultilineCalls.php',
        );
    }

    public function test_unresolvable_variadic_and_unpacked_calls_are_left_unchanged(): void
    {
        $this->assertFixturePasses(
            fixture: __DIR__ . '/Fixtures/MultilineNamedArgumentsFixer/Valid/UnresolvableCalls.php',
        );
    }

    public function test_ambiguous_conditional_union_and_unknown_assignments_are_left_unchanged(): void
    {
        $this->assertFixturePasses(
            fixture: __DIR__ . '/Fixtures/MultilineNamedArgumentsFixer/Valid/AmbiguousLocalReceivers.php',
        );
    }

    public function test_ambiguous_top_level_magic_and_captured_receivers_are_left_unchanged(): void
    {
        $this->assertFixturePasses(
            fixture: __DIR__ . '/Fixtures/MultilineNamedArgumentsFixer/Valid/AmbiguousScopeAndMagicCalls.php',
        );
    }

    public function test_ambiguous_and_dynamic_class_string_functions_are_left_unchanged(): void
    {
        $this->assertFixturePasses(
            fixture: __DIR__ . '/Fixtures/MultilineNamedArgumentsFixer/Valid/AmbiguousClassStringFunctionCalls.php',
        );
    }

    public function test_class_string_in_static_and_regular_arrow_functions_resolves_names(): void
    {
        $fixtureDirectory = __DIR__ . '/Fixtures/MultilineNamedArgumentsFixer';

        $this->assertFixtureIsFixedTo(
            inputFixture: $fixtureDirectory . '/Before/ClassStringFunctionCallsInArrowFunctions.php',
            expectedFixture: $fixtureDirectory . '/After/ClassStringFunctionCallsInArrowFunctions.php',
        );
    }

    public function test_class_string_function_with_complex_return_type_resolves_names(): void
    {
        $fixtureDirectory = __DIR__ . '/Fixtures/MultilineNamedArgumentsFixer';

        $this->assertFixtureIsFixedTo(
            inputFixture: $fixtureDirectory . '/Before/ComplexReturnTypeClassStringCalls.php',
            expectedFixture: $fixtureDirectory . '/After/ComplexReturnTypeClassStringCalls.php',
        );
    }
}
