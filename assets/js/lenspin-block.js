(function (blocks, element, components, blockEditor, data, serverSideRender) {
  'use strict';

  const el = element.createElement;
  const { SelectControl, PanelBody } = components;
  const { InspectorControls, useBlockProps } = blockEditor;
  const { useSelect } = data;
  const ServerSideRender = serverSideRender;

  blocks.registerBlockType('lenspin/visual', {
    title: 'LensPin Visual',
    description: 'Embed a lightweight Before/After Slider or Interactive Image Hotspot.',
    icon: 'image-flip-horizontal',
    category: 'media',
    attributes: {
      id: { type: 'number', default: 0 }
    },

    edit: function (props) {
      const { attributes, setAttributes } = props;
      const blockProps = useBlockProps();

      const items = useSelect(function (select) {
        return select('core').getEntityRecords('postType', 'lenspin_item', { per_page: 100 });
      }, []);

      const options = [{ label: '— Select a LensPin Visual —', value: 0 }];
      if (items && items.length) {
        items.forEach(function (item) {
          options.push({
            label: (item.title && item.title.rendered) ? item.title.rendered : ('#' + item.id),
            value: item.id
          });
        });
      }

      return el(
        'div',
        blockProps,
        el(
          InspectorControls,
          null,
          el(
            PanelBody,
            { title: 'LensPin Settings', initialOpen: true },
            el(SelectControl, {
              label: 'Choose Visual',
              value: attributes.id,
              options: options,
              onChange: function (val) {
                setAttributes({ id: parseInt(val, 10) || 0 });
              }
            })
          )
        ),
        attributes.id
          ? el(ServerSideRender, { block: 'lenspin/visual', attributes: attributes })
          : el(
              'div',
              { className: 'lp-placeholder' },
              'LensPin: Select a Before/After or Image Hotspot visual from the right sidebar.'
            )
      );
    },

    save: function () {
      return null;
    }
  });
})(
  window.wp.blocks,
  window.wp.element,
  window.wp.components,
  window.wp.blockEditor,
  window.wp.data,
  window.wp.serverSideRender
);
