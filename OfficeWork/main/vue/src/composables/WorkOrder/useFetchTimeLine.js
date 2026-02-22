import store from '../../store';


export async function getTimeLine() {
 

  const activeItemId = store.state.workOrderDetail?.active_item_id
  const workorderId = store.state.workOrderDetail?.data?.id
  if (!workorderId) return
  
  store.dispatch('timeline/clearTimeLineData')

  try {
    await store.dispatch('timeline/faultItemTimeline', {
      url: `/timeline?fault_item_id=${activeItemId || ''}&work_order_id=${workorderId || ''}`
    })
  } catch (error) {
    console.error(error)
    store.dispatch(
      'notification/showErrorNotification',
      { message: 'Error in Timeline' },
      { root: true }
    )
  }
}
