<script setup>
import { onMounted } from "vue";
import JsBarcode from "jsbarcode";

const props = defineProps(['inventoryItems']);
const emit = defineEmits(['close']);

onMounted(() => {
    printLabels();
});

function printLabels() {
    const items = props.inventoryItems;

    console.log(items);
    const labelWidth = '2.25in';
    const labelHeight = '1.25in';

    let labelContent = '';
    let labelIndex = 0;

    items.forEach((item) => {
        const parentName = item.name;
        const parentUid = item.uid;
        const itemType = item.inventory_type;

        const inventoryItems = item.inventory_item || [];

        inventoryItems.forEach((invItem) => {
            const upc = invItem.upc?.trim() || null;
            const attributes = invItem.attributes || [];

            let attributesHtml = '';
            if (itemType === 'matrix' && attributes.length > 0) {
                attributesHtml = `
                  <div style="font-size: 8px; margin-top: 2px;">
                    ${attributes.map(attr => `${attr.value}`).join(' | ')}
                  </div>
                `;
            }
            labelContent += `
              <div style="
                page-break-after: always;
                break-inside: avoid;
                width: ${labelWidth};
                height: ${labelHeight};
                padding: 10px;
                border: 1px solid #000;
                border-radius: 15px;
                font-family: Arial, sans-serif;
                font-size: 12px;
                box-sizing: border-box;
                margin: 0 auto;
                text-align: center;
                position: relative;
                display: flex;
                flex-direction: column;
                justify-content: center;
                align-items: center;
              ">
                <div style="font-weight: bold; margin-bottom: 2px; font-size: 9px; max-width: 100%; word-break: break-word;">
                  ${parentName} - ${parentUid}
                </div>

                ${attributesHtml}

                ${upc ? `
                  <div style="margin-top: 2px;">
                    <svg id="barcode-${labelIndex}"></svg>
                    <div style="margin-top: 2px; font-size: 8px;">${upc}</div>
                  </div>
                ` : `
                  <div style="color: #999; font-size: 8px; margin-top: 10px;">No barcode available</div>
                `}
              </div>
            `;

            labelIndex++;
        });
    });

    const iframe = document.createElement('iframe');
    iframe.style.position = 'absolute';
    iframe.style.width = '0';
    iframe.style.height = '0';
    iframe.style.border = 'none';
    document.body.appendChild(iframe);

    const iframeDoc = iframe.contentWindow.document;
    iframeDoc.open();
    iframeDoc.write(`
      <html>
        <head>
          <style>
            @media print {
              @page {
                size: ${labelWidth} ${labelHeight};
                margin: 0;
              }
              body {
                margin: 0;
                padding: 0;
                background: white;
              }
              div {
                page-break-inside: avoid;
                break-inside: avoid;
              }
            }
            body {
              margin: 0;
              padding: 0;
            }
          </style>
        </head>
        <body>
          ${labelContent}
        </body>
      </html>
    `);
    iframeDoc.close();

    iframe.onload = () => {
        let index = 0;
        items.forEach((item) => {
            const inventoryItems = item.inventory_item || [];
            inventoryItems.forEach((invItem) => {
                const upc = invItem.upc?.trim();
                if (upc) {
                    const barcodeElement = iframe.contentWindow.document.getElementById(`barcode-${index}`);
                    if (barcodeElement) {
                        JsBarcode(barcodeElement, upc, {
                            format: "CODE128",
                            width: 1,
                            height: 20,
                            displayValue: false,
                            margin: 0
                        });
                    }
                }
                index++;
            });
        });

        setTimeout(() => {
            iframe.contentWindow.focus();
            iframe.contentWindow.print();
            document.body.removeChild(iframe);
            emit('close');
        }, 600);
    };
}
</script>
