document.addEventListener( 'DOMContentLoaded', () => {
	const carousels = document.querySelectorAll( '.dmytro-services-carousel' );

	carousels.forEach( ( carousel ) => {
		const track = carousel.querySelector( '[data-carousel-track]' );
		const prevBtn = carousel.querySelector(
			'.dmytro-services-carousel__arrow--prev'
		);
		const nextBtn = carousel.querySelector(
			'.dmytro-services-carousel__arrow--next'
		);

		if ( ! track || ! prevBtn || ! nextBtn ) {
			return;
		}

		// Ширина одной карточки + gap — определяем динамически по первой карточке.
		const getScrollStep = () => {
			const firstCard = track.querySelector(
				'.dmytro-services-carousel__card'
			);
			if ( ! firstCard ) {
				return track.clientWidth;
			}
			const cardWidth = firstCard.getBoundingClientRect().width;
			const gap = parseFloat( getComputedStyle( track ).gap ) || 24;
			return cardWidth + gap;
		};

		prevBtn.addEventListener( 'click', () => {
			track.scrollBy( { left: -getScrollStep(), behavior: 'smooth' } );
		} );

		nextBtn.addEventListener( 'click', () => {
			track.scrollBy( { left: getScrollStep(), behavior: 'smooth' } );
		} );

		// Отключаем кнопки на краях скролла, чтобы было видно границы карусели.
		const updateArrowState = () => {
			const maxScroll = track.scrollWidth - track.clientWidth - 1;
			prevBtn.disabled = track.scrollLeft <= 0;
			nextBtn.disabled = track.scrollLeft >= maxScroll;
		};

		track.addEventListener( 'scroll', updateArrowState );
		window.addEventListener( 'resize', updateArrowState );
		updateArrowState();
	} );
} );