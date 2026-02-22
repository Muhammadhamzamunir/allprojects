import { genesisIcons } from "@formkit/icons"
// import { rootClasses } from './formkit.theme.mjs'

const legends = ['checkbox_multi', 'radio_multi', 'repeater', 'transferlist'];

function addAsteriskPlugin (node) {
    if (['button', 'submit', 'hidden', 'group', 'list', 'meta'].includes(node.props.type)) return;
    // const legendOrLabel = ['checkbox', 'radio'].includes(node.props.type) ? 'legend' : 'label'
    const legendOrLabel = legends.includes(`${node.props.type}${node.props.options ? '_multi' : ''}`) ? 'legend' : 'label';
    const schemaFn = node.props.definition.schema
    if (node.props.definition.schemaMemoKey) {
        node.props.definition.schemaMemoKey += 'add_astrisks'
    }
    node.props.definition.schema = (sectionsSchema = {}) => {
        sectionsSchema[legendOrLabel] = {
            children: ['$label', {
                $el: 'span',
                if: '$state.required',
                attrs: {
                    class: '$classes.asterisk',
                },
                children: ['*']
            }]
        }

        return schemaFn(sectionsSchema)
    }
}

export default {
    plugins: [addAsteriskPlugin],
    icons: {
        ...genesisIcons
    },
    // config: {
    //     rootClasses
    // }
}
