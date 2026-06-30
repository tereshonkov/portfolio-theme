import { useBlockProps } from '@wordpress/block-editor';
import ServerSideRender from '@wordpress/server-side-render';
import { __ } from '@wordpress/i18n';

export default function Edit( { attributes, name } ) {
	const blockProps = useBlockProps();

	return (
		<div { ...blockProps }>
			<p className="dmytro-project-filter__editor-note">
				{ __(
					'Project Filter — pulls live data from the "Projects" post type. Add or edit projects under Projects in the dashboard.',
					'dmytri-portfolio'
				) }
			</p>
			<ServerSideRender block={ name } attributes={ attributes } />
		</div>
	);
}