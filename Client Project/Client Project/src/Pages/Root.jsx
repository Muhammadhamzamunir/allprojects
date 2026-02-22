import React from 'react'
import { Outlet } from 'react-router-dom'

import Navbar from '../Components/Navbar'
import Footer from '../Components/Footer'
export default function Root() {
  return (
    <>

      <div className='overflow-x-hidden '>
      <Navbar />
      <Outlet />
      <Footer />
      </div>

    </>
  )
}
