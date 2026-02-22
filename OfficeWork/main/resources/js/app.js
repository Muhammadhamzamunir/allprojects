import './bootstrap';
const channel = Echo.channel('public.status.1');
channel.subscribed(()=>{
    console.log('Subscribed');
}).listen('.status', (event) => {
   if (event.model === 'Ticket'){
       $('#phase-'+event.id).text(event.phase.replace('_', ''));

       let background_color = 'secondary';
       switch (event.status) {
           case "under diagnostics": case "unpaid": case "in progress": case "unscheduled": case "pending": case "waiting for approval": case "waiting for parts":
               background_color = "danger";
               break;
           case "paid": case "completed": case "scheduled":
               background_color = "success";
               break;
           case "ready": case "ready to send":
               background_color = "info";
               break;
       }

       $('#phase_status-'+event.id).html(`
            <span class="badge badge-sm bg-gradient-`+ background_color +`">`+ event.status +`</span>
       `);
   }
});
