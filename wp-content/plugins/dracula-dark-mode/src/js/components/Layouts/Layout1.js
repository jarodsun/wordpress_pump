import {motion} from "framer-motion";

const transition = {
    duration: .5,
}

export default function Layout1({data}) {

    return (
        <>
            <div
                className={`toggle-icon-wrap`}>
                <motion.div className="toggle-icon __dark" layout transition={transition}></motion.div>
                <motion.div className="toggle-icon __light" layout transition={transition}></motion.div>
            </div>
        </>
    )
}