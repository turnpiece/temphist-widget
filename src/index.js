import { registerBlockType } from '@wordpress/blocks';
import { __ } from '@wordpress/i18n';

registerBlockType('temphist/widget', {
    title: __('TempHist Widget'),
    icon: 'cloud',
    category: 'widgets',
    edit: () => {
        return (
            <div className="temphist-widget-preview">
                <p>TempHist widget will appear here on the front-end.</p>
            </div>
        );
    },
    save: () => {
        return <div className="temphist-widget-container"></div>;
    },
});
