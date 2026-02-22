
const Butn = ({ type = 'submit', className, ...props }) => (
    <button
      type={type}
      className={`${className} btn bg-gradient-to-r from-gradient-1 to-gradient-2 hover:from-gradient-1 hover:to-gradient-5 ...  text-white`}
      {...props}
    />
  )
  
  export default Butn
