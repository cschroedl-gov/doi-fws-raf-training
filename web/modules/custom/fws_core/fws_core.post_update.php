<?php

/**
 * Delete all nodes of bundle 'test'.
 */
function fws_core_post_update_delete_test_nodes(&$sandbox) {
  // Init sandbox.
  if (!isset($sandbox['initialized'])) {
    $sandbox['initialized'] = TRUE;
    $sandbox['processed'] = 0;

    // Gather all NIDs for the 'test' bundle.
    $sandbox['nids'] = \Drupal::entityQuery('node')
      ->condition('type', 'test')
      ->accessCheck(FALSE)
      ->execute();

    $sandbox['total'] = count($sandbox['nids']);
  }

  // Nothing to do.
  if (empty($sandbox['nids'])) {
    $sandbox['#finished'] = 1;
    return 'No "test" nodes found.';
  }

  // Delete in chunks to keep memory low and avoid timeouts.
  $storage = \Drupal::entityTypeManager()->getStorage('node');
  $chunk = array_splice($sandbox['nids'], 0, 50);
  if ($chunk) {
    $nodes = $storage->loadMultiple($chunk);
    $storage->delete($nodes);

    $sandbox['processed'] += count($chunk);
  }

  // Progress.
  $sandbox['#finished'] = $sandbox['total'] > 0
    ? $sandbox['processed'] / $sandbox['total']
    : 1;

  if ($sandbox['#finished'] >= 1) {
    return t('Deleted @count "test" nodes.', ['@count' => $sandbox['processed']]);
  }
}
