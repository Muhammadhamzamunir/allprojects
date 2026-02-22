import React from 'react'
import hero from "../assets/images/hero.png"
import Blogs from '../Components/Blogs'
export default function BlogDetailPage() {
    return (
        <div className="md:flex justify-center items-center w-full relative lg:bottom-28 md:bottom-1 bottom-0 sm:bottom-5  mb-2 md:mb-0">
            <div className="md:w-3/4 sm:w-full px-6 md:px-0">
                <p className='mb-2 text-amber-600'>Home &gt; Blog list &gt; Blog detail</p>
                <h1 className='font-audiowide text-2xl md:text-3xl pb-6 uppercase'>Architectural Alchemy: Crafting Dreams into Concrete
                    Realities</h1>
                <p className='font-light leading-loose tracking-wider'>
                    Explore the magic where visionary blueprints transform into awe-inspiring landscapes. Join us on a journey through the realms of design, innovation, and the fascinating stories behind the structures that shape our world.                </p>
                <img src={hero} alt="" className='w-full max-h-[400px] aspect-square' />
                <h1 className='font-audiowide text-2xl uppercase pt-2'>
                    Interior design in architecture companies
                </h1>
                <p className='font-light leading-loose tracking-wider'>
                    Interior design in architecture companies involves the creation of functional and aesthetically pleasing interior spaces within buildings. Interior designers work closely with architects and clients to understand the purpose and requirements of the space and then develop design concepts that reflect the client's needs and preferences while also adhering to building codes and regulations.<br />
                    Interior design in architecture companies may involve the selection of materials, furnishings, and lighting to create a cohesive design scheme that enhances the overall aesthetic of the space. The interior designer may also work with engineers and contractors to ensure that the design is feasible and can be implemented within the construction budget.<br />
                    Overall, interior design is an important aspect of architecture that focuses on creating functional, visually appealing, and comfortable interior spaces that meet the needs of the building's occupants. Interior design in architecture companies involves the creation of functional and aesthetically pleasing interior spaces within buildings. Interior designers work closely with architects and clients to understand the purpose and requirements of the space and then develop design concepts that reflect the client's needs and preferences while also adhering to building codes and regulations.<br />
                    Interior design in architecture companies may involve the selection of materials, furnishings, and lighting to create a cohesive design scheme that enhances the overall aesthetic of the space. The interior designer may also work with engineers and contractors to ensure that the design is feasible and can be implemented within the construction budget.<br />
                    Overall, interior design is an important aspect of architecture that focuses on creating functional, visually appealing, and comfortable interior spaces that meet the needs of the building's occupants.<br />
                </p>

                <div className="flex ">
                    <div className='w-[50%] mr-3'>
                        <img src={hero} alt="" className='w-full' />
                    </div>
                    <div className='w-[50%] '>
                        <img src={hero} alt="" className='w-full' />
                    </div>
                </div>
                <p className='font-light leading-loose tracking-wider'>
                    Hub Construction employs over 3 000 employees, the majority of whom are based on project sites. We embrace holistic development and support for employees with the aim of being a first-choice employer within our sectors.<br />
                    Through a unique combination of engineering, construction and design disciplines and expertise, Concor delivers world class infrastructure solutions to customers and stakeholders across a broad range of industry sectors<br /><br />
                </p>
                <p className='font-light leading-loose tracking-wider'>
                    Through a unique combination of engineering, construction and design disciplines and expertise, Concor delivers world class infrastructure solutions to customers and stakeholders across a broad range of  </p>
                <h1 className='font-audiowide text-2xl uppercase pt-2'>
                    Interior design in architecture companies
                </h1>
                <p className='font-light leading-loose tracking-wider'>
                    Interior design in architecture companies involves the creation of functional and aesthetically pleasing interior spaces within buildings. Interior designers work closely with architects and clients to understand the purpose and requirements of the space and then develop design concepts that reflect the client's needs and preferences while also adhering to building codes and regulations.<br />
                    Interior design in architecture companies may involve the selection of materials, furnishings, and lighting to create a cohesive design scheme that enhances the overall aesthetic of the space. The interior designer may also work with engineers and contractors to ensure that the design is feasible and can be implemented within the construction budget.<br />
                    Overall, interior design is an important aspect of architecture that focuses on creating functional, visually appealing, and comfortable interior spaces that meet the needs of the building's occupants. Interior design in architecture companies involves the creation of functional and aesthetically pleasing interior spaces within buildings. Interior designers work closely with architects and clients to understand the purpose and requirements of the space and then develop design concepts that reflect the client's needs and preferences while also adhering to building codes and regulations.<br />
                    Interior design in architecture companies may involve the selection of materials, furnishings, and lighting to create a cohesive design scheme that enhances the overall aesthetic of the space. The interior designer may also work with engineers and contractors to ensure that the design is feasible and can be implemented within the construction budget.<br />
                    Overall, interior design is an important aspect of architecture that focuses on creating functional, visually appealing, and comfortable interior spaces that meet the needs of the building's occupants.<br />
                </p>


                <div className='pt-4'>
                    <Blogs />
                </div>
            </div>
        </div>
    )
}
