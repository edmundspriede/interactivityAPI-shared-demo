<?php defined( 'ABSPATH' ) || exit; ?>

<!--
    WIDGET 2 — REACTOR
    Namespace : shared-demo          (shared with Widget 1)
    Context   : { "role": "reactor" }  (distinct — identifies this instance)

    Reads  : state.items, state.checkedCount, state.checkedTitles
    Writes : state.items[n].checked (via Clear All → affects Widget 1)
             state.selectorPulsing  (triggers visual effect in Widget 1)
-->
<div
    class="ssd-widget ssd-widget--reactor"
    data-wp-interactive="shared-demo"
    data-wp-context='{"role":"reactor"}'
    data-wp-class--is-pulsing="state.reactorPulsing"
>

    <div class="ssd-widget__header">
        <span class="ssd-widget__badge ssd-widget__badge--amber">Widget 2</span>
        <h3 class="ssd-widget__title">Izvēles spogulis</h3>
        <p class="ssd-widget__desc">
            Reaktīvi attēlo Widget 1 izvēli. Poga zemāk ietekmē Widget 1.
        </p>
    </div>

    <!-- Live selection list — driven entirely by shared state.items -->
    <div class="ssd-reactor__list">

        <div
            class="ssd-reactor__empty"
            data-wp-class--is-hidden="state.hasSelection"
        >
            <span class="ssd-reactor__empty-icon">○</span>
            Nav izvēlēts neviens elements.
        </div>

        <template
            data-wp-each="state.checkedItems"
            data-wp-each-key="context.item.id"
        >
            <div class="ssd-reactor__item">
                <span class="ssd-reactor__item-dot" aria-hidden="true"></span>
                <span data-wp-text="context.item.title"></span>
            </div>
        </template>

    </div>

    <!-- Counter badge — updates live as Widget 1 toggles -->
    <div class="ssd-reactor__counter">
        <span class="ssd-reactor__count" data-wp-text="state.checkedCount"></span>
        <span class="ssd-reactor__count-label">izvēlēts</span>
    </div>

    <!-- "Clear All" — writes to shared state, visually resets Widget 1 -->
    <div class="ssd-widget__footer">
        <button
            type="button"
            class="ssd-clear-btn"
            data-wp-on--click="actions.clearAll"
            data-wp-bind--disabled="state.hasNoSelection"
        >
            ✕ &nbsp;Notīrīt visu (ietekmē Widget 1)
        </button>
    </div>

</div>
