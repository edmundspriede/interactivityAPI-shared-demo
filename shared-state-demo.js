/**
 * shared-state-demo.js
 *
 * ONE store, ONE namespace ('shared-demo'), TWO widget instances.
 *
 * Key concepts demonstrated:
 *  - state         : shared reactive object — any write re-renders ALL
 *                    elements bound to that value, across both widgets.
 *  - getContext()  : returns the context of the element that triggered
 *                    the action, used to tell widgets apart by 'role'.
 *  - Derived getters: computed from state, auto-update when state changes.
 *  - Cross-widget effect: clearAll() in Widget 2 mutates state.items
 *                    which Widget 1 is rendering → Widget 1 updates instantly.
 */

import { store, getContext } from '@wordpress/interactivity';

const { state } = store( 'shared-demo', {

    // ── Derived state (getters) ─────────────────────────────────────────────
    state: {
        /** Items that are currently checked — drives Widget 2's list. */
        get checkedItems() {
            return state.items.filter( ( i ) => i.checked );
        },

        /** Plain count — used in both widgets. */
        get checkedCount() {
            return state.items.filter( ( i ) => i.checked ).length;
        },

        /** Boolean helpers for conditional directives. */
        get hasSelection() {
            return state.checkedCount > 0;
        },
        get hasNoSelection() {
            return state.checkedCount === 0;
        },
    },

    // ── Actions ─────────────────────────────────────────────────────────────
    actions: {
        /**
         * WIDGET 1 action — toggles one item.
         * getContext().item is the reactive proxy from data-wp-each.
         * Writing to it updates state.items, which Widget 2 reads → both
         * widgets re-render from this single mutation.
         */
        toggleItem() {
            const ctx = getContext();
            if ( ! ctx?.item ) return;

            ctx.item.checked = ! ctx.item.checked;

            // Trigger a brief pulse on Widget 2 to show the cross-widget effect.
            pulseWidget( 'reactor' );
        },

        /**
         * WIDGET 2 action — clears every item.
         * Mutates state.items directly → Widget 1's buttons lose their
         * 'is-selected' class instantly, without Widget 1 knowing anything
         * about Widget 2's existence.
         */
        clearAll() {
            state.items.forEach( ( item ) => {
                item.checked = false;
            } );

            // Pulse Widget 1 so the user sees which widget was affected.
            pulseWidget( 'selector' );
        },
    },
} );

// ── Internal helper ──────────────────────────────────────────────────────────

/**
 * Briefly sets a pulse flag on the target widget's state, then resets it.
 * Template uses data-wp-class--is-pulsing to add a CSS animation class.
 *
 * @param {'selector'|'reactor'} target
 */
function pulseWidget( target ) {
    const key = target === 'selector' ? 'selectorPulsing' : 'reactorPulsing';
    state[ key ] = true;
    setTimeout( () => { state[ key ] = false; }, 600 );
}
