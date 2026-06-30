document.addEventListener( 'DOMContentLoaded', () => {
	const filterBlocks = document.querySelectorAll( '.dmytro-project-filter' );

	filterBlocks.forEach( ( block ) => {
		const buttonsWrap = block.querySelector( '[data-filter-buttons]' );
		const grid = block.querySelector( '[data-filter-grid]' );

		if ( ! buttonsWrap || ! grid ) {
			return;
		}

		const buttons = buttonsWrap.querySelectorAll( '[data-filter]' );
		const cards = grid.querySelectorAll( '[data-categories]' );

		buttonsWrap.addEventListener( 'click', ( event ) => {
			const button = event.target.closest( '[data-filter]' );
			if ( ! button ) {
				return;
			}

			const selected = button.dataset.filter;

			// Подсвечиваем активную кнопку.
			buttons.forEach( ( btn ) => btn.classList.remove( 'is-active' ) );
			button.classList.add( 'is-active' );

			// Показываем/прячем карточки по совпадению категории.
			cards.forEach( ( card ) => {
				const cardCategories = card.dataset.categories.split( ' ' );
				const matches = selected === 'all' || cardCategories.includes( selected );
				card.classList.toggle( 'is-hidden', ! matches );
			} );
		} );
	} );
} );