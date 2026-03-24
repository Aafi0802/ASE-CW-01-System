<?php // tests/Unit/Events/StockTransferEventsTest.php

use App\Events\StockTransferRequested;
use App\Events\StockTransferApproved;
use App\Events\StockTransferCompleted;
use App\Models\StockTransfer;
use App\Models\User;
use App\Listeners\NotifyRdcManagerOfTransferRequest;
use App\Listeners\NotifyTransferApprovedParties;
use App\Listeners\UpdateTransitLog;
use App\Listeners\NotifyTransferCompleted;
use Illuminate\Support\Facades\Queue;
use Illuminate\Events\CallQueuedListener;

it('StockTransferRequested queues NotifyRdcManagerOfTransferRequest', function () {
    Queue::fake();
    $transfer = StockTransfer::factory()->create();
    StockTransferRequested::dispatch($transfer);
    Queue::assertPushed(CallQueuedListener::class, fn ($job) => $job->class === NotifyRdcManagerOfTransferRequest::class);
});

it('StockTransferApproved queues NotifyTransferApprovedParties and UpdateTransitLog', function () {
    Queue::fake();
    $transfer = StockTransfer::factory()->create();
    $user = User::factory()->create();
    StockTransferApproved::dispatch($transfer, $user);
    Queue::assertPushed(CallQueuedListener::class, fn ($job) => $job->class === NotifyTransferApprovedParties::class);
    Queue::assertPushed(CallQueuedListener::class, fn ($job) => $job->class === UpdateTransitLog::class);
});

it('StockTransferCompleted queues UpdateTransitLog and NotifyTransferCompleted', function () {
    Queue::fake();
    $transfer = StockTransfer::factory()->create();
    StockTransferCompleted::dispatch($transfer);
    Queue::assertPushed(CallQueuedListener::class, fn ($job) => $job->class === UpdateTransitLog::class);
    Queue::assertPushed(CallQueuedListener::class, fn ($job) => $job->class === NotifyTransferCompleted::class);
});
