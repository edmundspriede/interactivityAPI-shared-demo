<?php defined( 'ABSPATH' ) || exit; ?>

<!--
    WIDGET 1 — SELECTOR
    Namespace : shared-demo         (shared with Widget 2)
    Context   : { "role": "selector" }  (distinct — identifies this instance)

    Reads  : state.items
    Writes : state.items[n].checked, state.reactorPulsing
-->
<div
    class="ssd-widget ssd-widget--selector"
    data-wp-interactive="shared-demo"
    data-wp-context='{"role":"selector"}'
    data-wp-class--is-pulsing="state.selectorPulsing"
>

    <div class="ssd-widget__header">
        <span class="ssd-widget__badge ssd-widget__badge--blue">Widget 1</span>
        <h3 class="ssd-widget__title">Izvēlies līdzekļus</h3>
        <p class="ssd-widget__desc">
            Izvēle nekavējoties parādās Widget 2.
        </p>
    </div>

    <div class="ssd-widget__list" role="group">
        <template
            data-wp-each="state.items"
            data-wp-each-key="context.item.id"
        >
            <button
                type="button"
                class="ssd-item"
                data-wp-class--is-selected="context.item.checked"
                data-wp-on--click="actions.toggleItem"
                data-wp-bind--aria-pressed="context.item.checked"
            >
                <span class="ssd-item__check" aria-hidden="true">✓</span>
                <span class="ssd-item__title" data-wp-text="context.item.title"></span>
            </button>
        </template>
    </div>

    <div class="ssd-widget__footer">
        <span class="ssd-widget__hint">
            Izvēlēts:
            <strong data-wp-text="state.checkedCount"></strong>
            /
            <?php echo count( ssd_get_items() ); ?>
        </span>
    </div>

</div>
