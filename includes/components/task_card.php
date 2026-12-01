<?php
/**
 * Reusable task card component.
 *
 * Required variables:
 *   array  $task            Task row from DB (includes category_name)
 *   bool   $isOverdue       Whether this task is overdue
 *   array  $taskComments    Pre-fetched comments for this task
 */
?>
<div class="task-card <?= $isOverdue ? 'task-card--overdue' : '' ?>">
    <div class="task-card__row">
        <div class="task-card__body">
            <h2 class="task-card__title <?= $isOverdue ? 'task-card__title--overdue' : '' ?>" data-search-title>
                <?= htmlspecialchars($task['title']) ?>
            </h2>

            <?php if (!empty($task['description'])): ?>
                <p class="task-card__desc <?= $isOverdue ? 'task-card__desc--overdue' : '' ?>" data-search-desc>
                    <?= nl2br(htmlspecialchars($task['description'])) ?>
                </p>
            <?php endif; ?>

            <div class="task-card__badges">
                <?php if (!empty($task['category_name'])): ?>
                    <span class="task-badge task-badge--category">
                        #<?= htmlspecialchars($task['category_name']) ?>
                    </span>
                <?php endif; ?>

                <span class="task-badge task-badge--priority task-badge--priority-<?= htmlspecialchars($task['priority']) ?>">
                    <?= ucfirst(htmlspecialchars($task['priority'])) ?> Priority
                </span>

                <?php if (!empty($task['due_date'])): ?>
                    <span class="task-badge task-badge--due <?= $isOverdue ? 'task-badge--overdue-due' : '' ?>">
                        <svg class="task-badge__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="3"/><path d="M8 3v4M16 3v4M3 10h18"/></svg>
                        <?= formatDate($task['due_date']) ?>
                    </span>
                <?php endif; ?>

                <?php if ($isOverdue): ?>
                    <?php $daysLate = daysOverdue($task['due_date']); ?>
                    <span class="task-badge task-badge--late">
                        <span class="task-badge__warn" aria-hidden="true">!</span>
                        <?= $daysLate ?> day<?= $daysLate !== 1 ? 's' : '' ?> overdue
                    </span>
                <?php endif; ?>
            </div>
        </div><!-- /task-card__body -->

        <div class="task-card__actions">
            <span class="task-status-badge <?= $task['status'] === 'completed' ? 'task-status-badge--done' : 'task-status-badge--pending' ?>">
                <?= htmlspecialchars($task['status']) ?>
            </span>
            <div class="task-card__btns">
                <!-- Quick complete: no need to open the edit form -->
                <form method="POST" action="tasks/toggle.php" class="inline">
                    <?= csrfField() ?>
                    <input type="hidden" name="id" value="<?= (int) $task['id'] ?>">
                    <button type="submit" class="task-btn task-btn--done inline-flex min-h-[44px] sm:min-h-[36px] items-center justify-center"
                            aria-label="<?= $task['status'] === 'completed' ? 'Reopen task' : 'Mark task complete' ?>">
                        <?= $task['status'] === 'completed' ? '↺ Reopen' : '✓ Complete' ?>
                    </button>
                </form>
                <a href="tasks/edit.php?id=<?= (int) $task['id'] ?>" class="task-btn task-btn--edit inline-flex min-h-[44px] sm:min-h-[36px] items-center justify-center"
                   aria-label="Edit task">Edit</a>
                <form method="POST" action="tasks/delete.php" class="inline"
                      onsubmit="return confirm('Delete this task?')">
                    <?= csrfField() ?>
                    <input type="hidden" name="id" value="<?= (int) $task['id'] ?>">
                    <button type="submit" class="task-btn task-btn--delete inline-flex min-h-[44px] sm:min-h-[36px] items-center justify-center" aria-label="Delete task">Delete</button>
                </form>
            </div>
        </div>
    </div><!-- /task-card__row -->

    <!-- Comment form -->
    <div class="mt-5">
        <form method="POST" action="comments/store.php" class="comment-form">
            <?= csrfField() ?>
            <input type="hidden" name="task_id" value="<?= (int) $task['id'] ?>">
            <input type="text" name="message" placeholder="Add comment…" aria-label="Add a comment" required
                   class="comment-input <?= $isOverdue ? 'overdue-input' : '' ?>">
            <button type="submit" class="comment-submit comment-button">Add</button>
        </form>
    </div>

    <!-- Comments list -->
    <h3 class="comment-heading mt-5 mb-3 <?= $isOverdue ? 'overdue-heading' : '' ?>">Comments</h3>

    <div class="comments-list space-y-3 mt-3">
        <?php foreach ($taskComments as $comment): ?>
            <?php require __DIR__ . '/comment_card.php'; ?>
        <?php endforeach; ?>
    </div>

</div><!-- /task-card -->
