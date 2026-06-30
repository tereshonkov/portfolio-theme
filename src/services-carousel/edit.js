import { useBlockProps } from '@wordpress/block-editor';
import ServerSideRender from '@wordpress/server-side-render';
import { __ } from '@wordpress/i18n';

export default function Edit( { attributes, name } ) {
	const blockProps = useBlockProps();

	return (
		<div { ...blockProps }>
			<p className="dmytro-services-carousel__editor-note">
				{ __(
					'Services Carousel — content is edited via theme code (services-carousel/block.json defaults). Preview below:',
					'dmytri-portfolio'
				) }
			</p>
			<ServerSideRender block={ name } attributes={ attributes } />
		</div>
	);
}