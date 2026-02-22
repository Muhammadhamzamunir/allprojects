import { createContext } from "react";

const AuthContext = createContext({ loading: true, auth: null, userRole: null });

export default AuthContext;
