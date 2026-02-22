// import React, { useMemo, useState } from "react";
// import { GoogleMap, Marker, InfoWindow, useJsApiLoader } from "@react-google-maps/api";

// const containerStyle = {
//   width: "100%",
//   height: "470px",
//   borderRadius: "20px"
// };

// export default function ProfessionalMap({ location, professionalName }) {
//   const { isLoaded } = useJsApiLoader({
//     googleMapsApiKey: import.meta.env.VITE_GOOGLE_MAPS_API_KEY
//   });

//   const center = useMemo(() => {
//     if (!location?.coordinates) return null;
//     const [lng, lat] = location.coordinates;
//     return { lat, lng };
//   }, [location]);

//   const [open, setOpen] = useState(true);

//   if (!isLoaded || !center) return null;

//   return (
//     <GoogleMap
//       mapContainerStyle={containerStyle}
//       center={center}
//       zoom={13}
//     >
//       <Marker
//         position={center}
//         onClick={() => setOpen(!open)}
//       />

//       {open && (
//         <InfoWindow position={center} onCloseClick={() => setOpen(false)}>
//           <div style={{ fontWeight: "bold" }}>
//             {professionalName}
//           </div>
//         </InfoWindow>
//       )}
//     </GoogleMap>
//   );
// }

// export default function LocationMap({ location, professionalName }) {
//     if (!location?.coordinates) return null;

//     const [lng, lat] = location.coordinates;

//     const src = `https://www.google.com/maps?q=${lat},${lng}&z=15&output=embed`;
//     console.log(src);

//     return (
//       <iframe
//         title="Google Map"
//         src={src}
//         style={{
//           width: "100%",
//           height: "470px",
//           border: 0,
//           borderRadius: "20px"
//         }}
//         loading="lazy"
//       ></iframe>
//     );
//   }

import React, { useMemo } from 'react';
import { MapContainer, TileLayer, Marker, Popup, Tooltip } from 'react-leaflet';
import L from 'leaflet';
import 'leaflet/dist/leaflet.css';

const markerIcon = L.icon({
  iconUrl: 'https://maps.gstatic.com/mapfiles/api-3/images/spotlight-poi2_hdpi.png',
  iconSize: [30, 40],
  iconAnchor: [15, 40],
  popupAnchor: [0, -36],
});

export default function LocationMap({ location, professionalName, height = '420px' }) {
  const center = useMemo(() => {
    if (!location?.coordinates) return null;
    const [lng, lat] = location.coordinates;
    return { lat, lng };
  }, [location]);

  if (!center) return null;

  return (
    <MapContainer
      center={center}
      zoom={13}
      scrollWheelZoom={true}
      // style={{ height: height, width: '100%', borderRadius: '14px' }}
      className="w-full h-[420px] "
    >
      <TileLayer url="https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png" />

      <Marker position={center} icon={markerIcon}>
        <Tooltip permanent direction="top" offset={[0, -40]}>
          {professionalName}
        </Tooltip>
      </Marker>
    </MapContainer>
  );
}
